<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\PageContent;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobApplicationRequest;
use App\Models\Setting;
use App\Models\Vacancy;
use App\Services\JobApplicationService;
use App\Support\FormGuard;
use App\Support\Markdown;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

final class CareersController extends Controller
{
    public function index(PageContent $pages): View
    {
        $c = $pages->get('careers');

        return view('pages.careers.index', [
            'c' => $c,
            'vacancies' => Vacancy::published()->orderByDesc('published_at')->get(),
            'categories' => Vacancy::CATEGORIES,
            'acceptSpeculative' => (bool) Setting::get('careers.accept_speculative', true),
            'formToken' => FormGuard::token(),
            'seo' => Seo::make($c['seo']['title'], $c['seo']['description'], $c['hero']['image']),
        ]);
    }

    public function show(string $slug): View
    {
        $vacancy = Vacancy::published()->where('slug', $slug)->firstOrFail();

        return view('pages.careers.show', [
            'vacancy' => $vacancy,
            'html' => Markdown::toHtml($vacancy->body),
            'formToken' => FormGuard::token(),
            'categories' => Vacancy::CATEGORIES,
            // No JobPosting structured data: it requires a job location, which this site does not publish.
            'seo' => Seo::make($vacancy->title.' — Careers', $vacancy->summary),
        ]);
    }

    public function apply(JobApplicationRequest $request, JobApplicationService $applications): RedirectResponse
    {
        abort_if(! $request->filled('vacancy_id') && ! Setting::get('careers.accept_speculative', true), 403);

        $application = $applications->submit($request->validated(), $request->file('cv'), $request->ip());

        return redirect()->to(url()->previous(route('careers.index')).'#apply')->with('application_reference', $application->reference);
    }
}
