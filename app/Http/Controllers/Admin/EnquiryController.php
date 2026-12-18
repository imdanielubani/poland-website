<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\CsvExport;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class EnquiryController extends Controller
{
    public function index(Request $request, ActivityCatalog $catalog): View
    {
        $filters = $this->filters($request);

        return view('admin.enquiries.index', [
            'enquiries' => $this->query($filters)->with('assignee')->latest()->paginate(25)->withQueryString(),
            'filters' => $filters,
            'areas' => $catalog->all()->pluck('name', 'slug')->put('general', 'General or other'),
            'counts' => Enquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Enquiry $enquiry, ActivityCatalog $catalog): View
    {
        // Viewing personal data is itself recorded (accountability under GDPR art. 5(2)).
        AuditLog::record('enquiries.viewed', $enquiry);

        return view('admin.enquiries.show', [
            'enquiry' => $enquiry->load(['notes.author', 'assignee']),
            'area' => $catalog->find((string) $enquiry->business_area)['name'] ?? 'General or other',
            'assignees' => User::where('is_active', true)->orderBy('name')->get()->filter(fn (User $u) => $u->hasPermission('enquiries.view'))->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
        ]);

        $enquiry->forceFill([
            'status' => $data['status'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'closed_at' => $data['status'] === 'closed' ? ($enquiry->closed_at ?? now()) : null,
        ]);
        $changed = array_keys($enquiry->getDirty());
        $enquiry->save();
        if ($changed !== []) {
            AuditLog::record('enquiries.updated', $enquiry, null, ['fields' => $changed, 'status' => $enquiry->status]);
        }

        return back()->with('status', 'Enquiry updated.');
    }

    public function addNote(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $request->validate(['note' => ['required', 'string', 'max:5000']]);
        $note = $enquiry->notes()->make(['note' => $request->string('note')->toString()]);
        $note->forceFill(['user_id' => $request->user()->getKey()])->save();
        if ($enquiry->status === 'new') {
            $enquiry->forceFill(['status' => 'in_progress'])->save();
        }
        AuditLog::record('enquiries.note_added', $enquiry);

        return back()->with('status', 'Note added.');
    }

    /** Erasure on request or at the end of the retention period. */
    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        AuditLog::record('enquiries.deleted', null, "Enquiry {$enquiry->reference} deleted");
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', "Enquiry {$enquiry->reference} and its notes were deleted.");
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        AuditLog::record('enquiries.exported', null, null, array_filter($filters));

        $rows = $this->query($filters)->oldest()->lazy(500)->map(fn (Enquiry $e) => [
            $e->reference, $e->created_at->toDateTimeString(), $e->statusLabel(), $e->full_name, $e->company, $e->email,
            $e->business_area, $e->subject, $e->message, $e->consent_at?->toDateTimeString(), $e->privacy_version,
        ]);

        return CsvExport::download('enquiries-'.now()->format('Y-m-d-His').'.csv',
            ['Reference', 'Received', 'Status', 'Full name', 'Company', 'Email', 'Business area', 'Subject', 'Message', 'Privacy confirmed', 'Policy version'],
            $rows);
    }

    /** @return array<string, string|null> */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Enquiry::STATUSES))],
            'area' => ['nullable', 'string', 'max:120'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        return array_merge(['q' => null, 'status' => null, 'area' => null, 'from' => null, 'to' => null], $data);
    }

    private function query(array $f): Builder
    {
        return Enquiry::query()
            ->when($f['q'], function (Builder $q, string $term): void {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn (Builder $w) => $w->where('reference', 'like', $like)->orWhere('full_name', 'like', $like)
                    ->orWhere('email', 'like', $like)->orWhere('company', 'like', $like)->orWhere('subject', 'like', $like));
            })
            ->when($f['status'], fn (Builder $q, $s) => $q->where('status', $s))
            ->when($f['area'], fn (Builder $q, $a) => $q->where('business_area', $a))
            ->when($f['from'], fn (Builder $q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($f['to'], fn (Builder $q, $d) => $q->whereDate('created_at', '<=', $d));
    }
}
