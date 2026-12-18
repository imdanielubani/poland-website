<x-layouts.admin title="Applications">
    <form method="GET" class="admin-card mb-6 grid gap-4 md:grid-cols-4 md:items-end">
        <div><label class="field-label" for="q">Search</label><input class="field" id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" maxlength="100"></div>
        <div><label class="field-label" for="vacancy">Position</label><select class="field" id="vacancy" name="vacancy"><option value="">All</option><option value="speculative" @selected(($filters['vacancy'] ?? '') === 'speculative')>Speculative</option>@foreach ($vacancies as $id => $t)<option value="{{ $id }}" @selected(($filters['vacancy'] ?? '') == $id)>{{ $t }}</option>@endforeach</select></div>
        <div><label class="field-label" for="status">Status</label><select class="field" id="status" name="status"><option value="">All</option>@foreach (\App\Models\JobApplication::STATUSES as $k => $v)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="flex gap-2"><button class="btn btn-sm" type="submit">Filter</button><a class="btn btn-outline btn-sm" href="{{ route('admin.applications.index') }}">Reset</a></div>
    </form>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Reference</th><th scope="col">Received</th><th scope="col">Candidate</th><th scope="col">Position</th><th scope="col">Status</th></tr></thead>
            <tbody>
                @forelse ($applications as $a)
                    <tr>
                        <td class="font-mono text-sm"><a class="link-u-static" href="{{ route('admin.applications.show', $a) }}">{{ $a->reference }}</a></td>
                        <td class="whitespace-nowrap">{{ $a->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $a->full_name }}</td>
                        <td>{{ $a->vacancy?->title ?? 'Speculative · '.(\App\Models\Vacancy::CATEGORIES[$a->category] ?? '—') }}</td>
                        <td><x-admin.status :value="$a->status" :label="$a->statusLabel()" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">No applications.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $applications->links('partials.pagination') }}</div>
</x-layouts.admin>
