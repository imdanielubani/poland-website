<x-layouts.admin title="Business activities">
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">#</th><th scope="col">Area</th><th scope="col">PKD</th><th scope="col">Type</th><th scope="col">Visibility</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($activities as $a)
                    <tr>
                        <td class="font-mono text-sm">{{ $a->sort_order }}</td>
                        <td>{{ $a->name }}</td>
                        <td class="font-mono text-sm">{{ implode(', ', $a->pkd_codes) }}</td>
                        <td>{{ $a->status === 'principal' ? 'Principal' : 'Registered' }}</td>
                        <td><x-admin.status :value="$a->is_published ? 'published' : 'draft'" :label="$a->is_published ? 'Visible' : 'Hidden'" /></td>
                        <td class="text-right"><a class="link-u-static" href="{{ route('admin.activities.edit', $a) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
