<x-layouts.admin title="Audit log">
    <form method="GET" class="admin-card mb-6 grid gap-4 md:grid-cols-5 md:items-end">
        <div><label class="field-label" for="action">Action</label>
            <select class="field" id="action" name="action"><option value="">All</option>@foreach ($actions as $a)<option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ $a }}</option>@endforeach</select></div>
        <div><label class="field-label" for="user">Administrator</label>
            <select class="field" id="user" name="user"><option value="">All</option>@foreach ($users as $id => $name)<option value="{{ $id }}" @selected((int) ($filters['user'] ?? 0) === $id)>{{ $name }}</option>@endforeach</select></div>
        <div><label class="field-label" for="from">From</label><input class="field" type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div><label class="field-label" for="to">To</label><input class="field" type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="flex gap-2"><button class="btn btn-sm" type="submit">Filter</button><a class="btn btn-outline btn-sm" href="{{ route('admin.audit.index') }}">Reset</a></div>
    </form>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Time</th><th scope="col">Action</th><th scope="col">By</th><th scope="col">Subject</th><th scope="col">Details</th><th scope="col">IP</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap"><time datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->format('Y-m-d H:i:s') }}</time></td>
                        <td class="font-mono text-sm">{{ $log->action }}</td>
                        <td>{{ $log->user?->name ?? '—' }}</td>
                        <td class="text-sm">{{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }}</td>
                        <td class="text-sm text-muted">{{ $log->description }} @if ($log->properties)<code class="block break-all font-mono text-xs">{{ json_encode($log->properties, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</code>@endif</td>
                        <td class="font-mono text-xs">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No matching events.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $logs->links('partials.pagination') }}</div>
</x-layouts.admin>
