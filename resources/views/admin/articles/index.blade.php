<x-layouts.admin title="Articles">
    <x-slot:actions><a class="btn btn-sm" href="{{ route('admin.articles.create') }}">New article</a></x-slot:actions>
    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3">
        <div class="grow"><label class="field-label" for="q">Search titles</label><input class="field" id="q" name="q" type="search" value="{{ $search }}" maxlength="100"></div>
        <div><label class="field-label" for="status">Status</label><select class="field" id="status" name="status"><option value="">All</option><option value="published" @selected($status === 'published')>Published</option><option value="draft" @selected($status === 'draft')>Draft</option></select></div>
        <button class="btn btn-sm" type="submit">Filter</button>
    </form>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Title</th><th scope="col">Type</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col">Publication</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($articles as $a)
                    <tr>
                        <td>{{ $a->title }} @if ($a->is_featured)<span class="badge badge-lime ml-1">Featured</span>@endif</td>
                        <td>{{ $a->typeLabel() }}</td>
                        <td>{{ $a->category?->name ?? '—' }}</td>
                        <td><x-admin.status :value="$a->status === 'published' && $a->published_at?->isFuture() ? 'scheduled' : $a->status" /></td>
                        <td class="whitespace-nowrap">{{ $a->published_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        <td class="whitespace-nowrap text-right">
                            @if ($a->isPublished())<a class="link-u-static mr-3" href="{{ route('insights.show', $a->slug) }}" target="_blank" rel="noopener">View</a>@endif
                            <a class="link-u-static" href="{{ route('admin.articles.edit', $a) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No articles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $articles->links('partials.pagination') }}</div>
</x-layouts.admin>
