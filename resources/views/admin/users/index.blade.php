<x-layouts.admin title="Administrators">
    <x-slot:actions><a class="btn btn-sm" href="{{ route('admin.users.create') }}">New administrator</a></x-slot:actions>
    <div class="admin-card overflow-x-auto p-0">
        <table class="admin-table">
            <thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Two-factor</th><th scope="col">Last sign-in</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role?->name ?? '—' }}</td>
                        <td>{{ $u->hasTwoFactorEnabled() ? 'On' : 'Off' }}</td>
                        <td>{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td><x-admin.status :value="$u->is_active ? 'active' : 'inactive'" /></td>
                        <td class="text-right"><a class="link-u-static" href="{{ route('admin.users.edit', $u) }}">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links('partials.pagination') }}</div>
</x-layouts.admin>
