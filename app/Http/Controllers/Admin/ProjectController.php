<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesSeo;
use App\Http\Controllers\Controller;
use App\Models\BusinessActivity;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Portfolio entries. A project can be published only after an administrator
 * confirms it is documented and approved for publication (is_verified).
 */
final class ProjectController extends Controller
{
    use ManagesSeo;

    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::with('category')->orderBy('sort_order')->latest()->paginate(25)]);
    }

    public function create(): View
    {
        return $this->form(new Project(['status' => 'draft']));
    }

    public function store(Request $request): RedirectResponse
    {
        $project = new Project;
        $this->persist($request, $project);

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project created.');
    }

    public function edit(Project $project): View
    {
        return $this->form($project->load('seo'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->persist($request, $project);

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project saved.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->seo()?->delete();
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }

    private function form(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => ProjectCategory::orderBy('name')->pluck('name', 'id'),
            'activities' => BusinessActivity::orderBy('sort_order')->pluck('name', 'id'),
        ]);
    }

    private function persist(Request $request, Project $project): void
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'regex:/^[a-z0-9-]+$/', Rule::unique('projects', 'slug')->ignore($project)],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:100000'],
            'project_category_id' => ['nullable', 'integer', Rule::exists('project_categories', 'id')],
            'business_activity_id' => ['nullable', 'integer', Rule::exists('business_activities', 'id')],
            'period' => ['nullable', 'string', 'max:60'],
            'status' => ['required', 'in:draft,published,archived'],
            'is_verified' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
        ] + $this->seoRules());

        if ($data['status'] === 'published' && ! $request->boolean('is_verified')) {
            throw ValidationException::withMessages(['is_verified' => 'Confirm that the project is documented and approved for publication before publishing it.']);
        }

        $project->fill([
            'title' => $data['title'], 'slug' => $data['slug'], 'summary' => $data['summary'], 'body' => $data['body'] ?? null,
            'project_category_id' => $data['project_category_id'] ?? null, 'business_activity_id' => $data['business_activity_id'] ?? null,
            'period' => $data['period'] ?? null, 'status' => $data['status'], 'is_verified' => $request->boolean('is_verified'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        if ($data['status'] === 'published') {
            $project->published_at ??= now();
        }
        $project->save();
        $this->saveSeo($project, $request);
    }
}
