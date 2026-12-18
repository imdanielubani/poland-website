<x-layouts.admin title="Enquiries">
    @can('enquiries.export')
        <x-slot:actions><a class="btn btn-sm btn-outline" href="{{ route('admin.enquiries.export', array_filter($filters)) }}">Export CSV</a></x-slot:actions>
    @endcan
    <ul class="mb-5 flex flex-wrap gap-2 text-sm" aria-label="Status">
        <li><a href="{{ route('admin.enquiries.index') }}" @class(['badge', 'badge-ink' => ! $filters['status']])>All · {{ $counts->sum() }}</a></li>
        @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
            <li><a href="{{ route('admin.enquiries.index', ['status' => $key]) }}" @class(['badge', 'badge-ink' => $filters['status'] === $key])>{{ $label }} · {{ $counts[$key] ?? 0 }}</a></li>
        @endforeach
    </ul>
    <form method="GET" class="admin-card mb-6 grid gap-4 md:grid-cols-6 md:items-end">
        <div class="md:col-span-2"><label class="field-label" for="q">Search</label><input class="field" id="q" name="q" type="search" value="{{ $filters['q'] }}" maxlength="100" placeholder="Name, email, company, subject or reference"></div>
        <div><label class="field-label" for="area">Area</label><select class="field" id="area" name="area"><option value="">All</option>@foreach ($areas as $k => $v)<option value="{{ $k }}" @selected($filters['area'] === $k)>{{ $v }}</option>@endforeach</select></div>
        <div><label class="field-label" for="from">From</label><input class="field" type="date" id="from" name="from" value="{{ $filters['from'] }}"></div>
        <div><label class="field-label" for="to">To</label><input class="field" type="date" id="to" name="to" value="{{ $filters['to'] }}"></div>
        <div class="flex gap-2">@if ($filters['status'])<input type="hidden" name="status" value="{{ $filters['status'] }}">@endif<button class="btn btn-sm" type="submit">Filter</button><a class="btn btn-outline btn-sm" href="{{ route('admin.enquiries.index') }}">Reset</a></div>
    </form>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Reference</th><th scope="col">Received</th><th scope="col">From</th><th scope="col">Subject</th><th scope="col">Area</th><th scope="col">Assigned</th><th scope="col">Status</th></tr></thead>
            <tbody>
                @forelse ($enquiries as $e)
                    <tr>
                        <td class="font-mono text-sm"><a class="link-u-static" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->reference }}</a></td>
                        <td class="whitespace-nowrap">{{ $e->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $e->full_name }}@if ($e->company)<span class="block text-sm text-muted">{{ $e->company }}</span>@endif</td>
                        <td>{{ Str::limit($e->subject, 60) }}</td>
                        <td class="text-sm">{{ $areas[$e->business_area] ?? $e->business_area }}</td>
                        <td class="text-sm">{{ $e->assignee?->name ?? '—' }}</td>
                        <td><x-admin.status :value="$e->status" :label="$e->statusLabel()" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">No enquiries match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $enquiries->links('partials.pagination') }}</div>
</x-layouts.admin>
