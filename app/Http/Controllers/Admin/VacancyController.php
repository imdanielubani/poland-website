<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Vacancy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Vacancies. Only real, approved openings should be published; the public
 * Careers page states plainly when there are none.
 */
final class VacancyController extends Controller
{
    public const EMPLOYMENT_TYPES = ['full-time' => 'Full-time', 'part-time' => 'Part-time', 'contract' => 'Contract', 'internship' => 'Internship'];

    public const WORK_MODES = ['on-site' => 'On-site', 'hybrid' => 'Hybrid', 'remote' => 'Remote'];

    public function index(): View
    {
        return view('admin.vacancies.index', ['vacancies' => Vacancy::withCount('applications')->latest()->paginate(25)]);
    }

    public function create(): View
    {
        return $this->form(new Vacancy(['status' => 'draft']));
    }

    public function store(Request $request): RedirectResponse
    {
        $vacancy = new Vacancy;
        $this->persist($request, $vacancy);
        AuditLog::record('vacancies.created', $vacancy);

        return redirect()->route('admin.vacancies.edit', $vacancy)->with('status', 'Vacancy created.');
    }

    public function edit(Vacancy $vacancy): View
    {
        return $this->form($vacancy);
    }

    public function update(Request $request, Vacancy $vacancy): RedirectResponse
    {
        $this->persist($request, $vacancy);
        AuditLog::record('vacancies.updated', $vacancy, null, ['status' => $vacancy->status]);

        return redirect()->route('admin.vacancies.edit', $vacancy)->with('status', 'Vacancy saved.');
    }

    public function destroy(Vacancy $vacancy): RedirectResponse
    {
        if ($vacancy->applications()->exists()) {
            return back()->withErrors(['status' => 'This vacancy has applications. Close it instead of deleting it.']);
        }
        AuditLog::record('vacancies.deleted', null, $vacancy->title);
        $vacancy->delete();

        return redirect()->route('admin.vacancies.index')->with('status', 'Vacancy deleted.');
    }

    private function form(Vacancy $vacancy): View
    {
        return view('admin.vacancies.form', ['vacancy' => $vacancy, 'types' => self::EMPLOYMENT_TYPES, 'modes' => self::WORK_MODES]);
    }

    private function persist(Request $request, Vacancy $vacancy): void
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'regex:/^[a-z0-9-]+$/', Rule::unique('vacancies', 'slug')->ignore($vacancy)],
            'category' => ['required', Rule::in(array_keys(Vacancy::CATEGORIES))],
            'employment_type' => ['nullable', Rule::in(array_keys(self::EMPLOYMENT_TYPES))],
            'work_mode' => ['nullable', Rule::in(array_keys(self::WORK_MODES))],
            'summary' => ['required', 'string', 'max:400'],
            'body' => ['required', 'string', 'max:50000'],
            'status' => ['required', 'in:draft,published,closed'],
            'closes_on' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $vacancy->fill($data);
        if ($data['status'] === 'published') {
            $vacancy->published_at ??= now();
        }
        $vacancy->save();
    }
}
