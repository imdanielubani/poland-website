<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Support\Markdown;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Portfolio. Only projects that are published AND marked verified are ever shown.
 */
final class ProjectController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();
        $category = $categorySlug !== '' ? ProjectCategory::where('slug', $categorySlug)->first() : null;

        $projects = Project::query()->published()->with(['category', 'cover', 'activity'])
            ->when($category, fn (Builder $q) => $q->where('project_category_id', $category->id))
            ->orderBy('sort_order')->orderByDesc('published_at')
            ->paginate(self::PER_PAGE)->withQueryString();

        return view('pages.projects.index', [
            'projects' => $projects,
            'categories' => ProjectCategory::whereHas('projects', fn (Builder $q) => $q->published())->orderBy('name')->get(),
            'category' => $category,
            'seo' => Seo::make('Projects', 'Selected projects of RAVHOLD Sp. z o.o. Only projects that have been verified and approved for publication are shown.'),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()->published()->with(['category', 'cover', 'activity', 'images.media', 'seo'])->where('slug', $slug)->firstOrFail();

        return view('pages.projects.show', [
            'project' => $project,
            'html' => Markdown::toHtml((string) $project->body),
            'seo' => Seo::make($project->seoTitle($project->title), $project->seoDescription($project->summary)),
        ]);
    }
}
