<x-layouts.admin title="Pages">
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Page</th><th scope="col">Address</th><th scope="col">Status</th><th scope="col">Last edited</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($pages as $p)
                    <tr>
                        <td>{{ $p->title }}</td>
                        <td class="font-mono text-sm">{{ $p->slug === 'home' ? '/' : '/'.($p->slug === 'investments' ? 'investments-and-development' : $p->slug) }}</td>
                        <td><x-admin.status :value="$p->status" /></td>
                        <td>{{ $p->updated_at->diffForHumans() }}@if ($p->editor) · {{ $p->editor->name }}@endif</td>
                        <td class="text-right"><a class="link-u-static" href="{{ route('admin.pages.edit', $p) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="mt-4 text-sm text-muted">Legal pages are maintained as reviewed documents in the codebase so that every change goes through legal review.</p>
</x-layouts.admin>
