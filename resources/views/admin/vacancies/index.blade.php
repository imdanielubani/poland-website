<x-layouts.admin title="Vacancies">
    <x-slot:actions><a class="btn btn-sm" href="{{ route('admin.vacancies.create') }}">New vacancy</a></x-slot:actions>
    <p class="mb-6 rounded-xl bg-sand-soft p-4 text-sm">Publish only genuine, approved openings. When none are published, the Careers page says so and accepts speculative applications.</p>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Title</th><th scope="col">Area</th><th scope="col">Closes</th><th scope="col">Applications</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($vacancies as $v)
                    <tr>
                        <td>{{ $v->title }}</td>
                        <td>{{ $v->categoryLabel() }}</td>
                        <td>{{ $v->closes_on?->format('Y-m-d') ?? '—' }}</td>
                        <td><a class="link-u-static" href="{{ route('admin.applications.index', ['vacancy' => $v->id]) }}">{{ $v->applications_count }}</a></td>
                        <td><x-admin.status :value="$v->status" /></td>
                        <td class="text-right"><a class="link-u-static" href="{{ route('admin.vacancies.edit', $v) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No vacancies.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $vacancies->links('partials.pagination') }}</div>
</x-layouts.admin>
