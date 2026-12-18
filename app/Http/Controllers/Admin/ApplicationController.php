<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\JobApplication;
use App\Models\Vacancy;
use App\Services\JobApplicationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $f = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(JobApplication::STATUSES))],
            'vacancy' => ['nullable', 'string', 'max:20'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        return view('admin.applications.index', [
            'applications' => JobApplication::with('vacancy')
                ->when($f['status'] ?? null, fn (Builder $q, $s) => $q->where('status', $s))
                ->when(($f['vacancy'] ?? null) === 'speculative', fn (Builder $q) => $q->whereNull('vacancy_id'))
                ->when(ctype_digit((string) ($f['vacancy'] ?? '')), fn (Builder $q) => $q->where('vacancy_id', (int) $f['vacancy']))
                ->when($f['q'] ?? null, fn (Builder $q, $t) => $q->where(fn (Builder $w) => $w->where('full_name', 'like', '%'.addcslashes($t, '%_\\').'%')->orWhere('email', 'like', '%'.addcslashes($t, '%_\\').'%')->orWhere('reference', 'like', '%'.addcslashes($t, '%_\\').'%')))
                ->latest()->paginate(25)->withQueryString(),
            'vacancies' => Vacancy::orderBy('title')->pluck('title', 'id'),
            'filters' => $f,
        ]);
    }

    public function show(JobApplication $application): View
    {
        AuditLog::record('applications.viewed', $application);

        return view('admin.applications.show', ['application' => $application->load('vacancy'), 'categories' => Vacancy::CATEGORIES]);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $application->forceFill($data)->save();
        AuditLog::record('applications.updated', $application, null, ['status' => $application->status]);

        return back()->with('status', 'Application updated.');
    }

    /** Streams the CV from private storage as a download (never rendered inline). */
    public function cv(JobApplication $application): StreamedResponse
    {
        abort_unless(Storage::disk(JobApplicationService::DISK)->exists($application->cv_path), 404);
        AuditLog::record('applications.cv_downloaded', $application);

        return Storage::disk(JobApplicationService::DISK)->download($application->cv_path, $application->reference.'-'.$application->cv_original_name, [
            'Content-Type' => $application->cv_mime,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function destroy(JobApplication $application, JobApplicationService $service): RedirectResponse
    {
        AuditLog::record('applications.deleted', null, "Application {$application->reference} deleted");
        $service->delete($application);

        return redirect()->route('admin.applications.index')->with('status', "Application {$application->reference} and its CV were deleted.");
    }
}
