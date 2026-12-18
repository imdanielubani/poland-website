<x-layouts.admin title="Projects">
    <x-slot:actions><a class="btn btn-sm" href="{{ route('admin.projects.create') }}">New project</a></x-slot:actions>
    <p class="mb-6 rounded-xl bg-sand-soft p-4 text-sm">Only projects marked as verified — documented and approved for publication by the parties involved — can be published.</p>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Title</th><th scope="col">Category</th><th scope="col">Verified</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($projects as $p)
                    <tr>
                        <td>{{ $p->title }}</td>
                        <td>{{ $p->category?->name ?? '—' }}</td>
                        <td>{{ $p->is_verified ? 'Yes' : 'No' }}</td>
                        <td><x-admin.status :value="$p->status" /></td>
                        <td class="text-right"><a class="link-u-static" href="{{ route('admin.projects.edit', $p) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">No projects yet. The public portfolio shows an explanatory notice until a verified project is published.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $projects->links('partials.pagination') }}</div>
</x-layouts.admin>
