<x-layouts.admin title="Article categories">
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="admin-card overflow-x-auto p-0 xl:col-span-2">
            <table class="admin-table">
                <thead><tr><th scope="col">Name</th><th scope="col">Slug</th><th scope="col">Articles</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                    @foreach ($categories as $c)
                        <tr>
                            <td>{{ $c->name }}<span class="block text-sm text-muted">{{ $c->description }}</span></td>
                            <td class="font-mono text-sm">{{ $c->slug }}</td>
                            <td>{{ $c->articles_count }}</td>
                            <td class="whitespace-nowrap text-right">
                                <a class="link-u-static" href="{{ route('admin.categories.edit', $c) }}">Edit</a>
                                @if ($c->articles_count === 0)
                                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="ml-3 inline" x-data x-on:submit="confirmSubmit($event, 'Delete this category?')">@csrf @method('DELETE')<button class="text-error hover:underline" type="submit">Delete</button></form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="admin-card space-y-5">
            @csrf
            @if ($category->exists) @method('PUT') @endif
            <h2 class="text-lg tracking-tight">{{ $category->exists ? 'Edit category' : 'New category' }}</h2>
            <x-admin.input name="name" label="Name" :value="$category->name" required maxlength="80" />
            <x-admin.input name="slug" label="Slug" :value="$category->slug" maxlength="120" help="Leave empty to generate from the name." />
            <x-admin.textarea name="description" label="Description" :value="$category->description" rows="3" maxlength="300" />
            <div class="flex gap-3"><x-ui.button type="submit">{{ $category->exists ? 'Save' : 'Create' }}</x-ui.button>@if ($category->exists)<a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Cancel</a>@endif</div>
        </form>
    </div>
</x-layouts.admin>
