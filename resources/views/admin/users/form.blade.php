<x-layouts.admin :title="$user->exists ? 'Edit administrator' : 'New administrator'">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="admin-card max-w-2xl space-y-5">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div><label class="field-label" for="name">Full name</label><input class="field" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120"></div>
        <div><label class="field-label" for="email">Email address</label><input class="field" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="190"></div>
        <fieldset>
            <legend class="field-label">Role</legend>
            <div class="mt-2 space-y-2">
                @foreach ($roles as $role)
                    <label class="flex items-start gap-3 rounded-xl border border-stone-mid p-3 has-[:checked]:border-moss has-[:checked]:bg-lime-pale">
                        <input type="radio" name="role_id" value="{{ $role->id }}" class="mt-1 accent-moss" @checked((int) old('role_id', $user->role_id) === $role->id) required>
                        <span><span class="font-medium">{{ $role->name }}</span><span class="block text-sm text-muted">{{ $role->description }}</span></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        @if ($user->exists)
            <label class="flex items-center gap-3"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="size-4 accent-moss" @checked(old('is_active', $user->is_active))> Account active</label>
        @else
            <p class="text-sm text-muted">The new administrator will receive an email link to choose their own password.</p>
        @endif
        <div class="flex gap-3"><x-ui.button type="submit">{{ $user->exists ? 'Save changes' : 'Create account' }}</x-ui.button><a class="btn btn-outline" href="{{ route('admin.users.index') }}">Cancel</a></div>
    </form>
    @if ($user->exists && $user->hasTwoFactorEnabled() && ! auth()->user()->is($user))
        <form method="POST" action="{{ route('admin.users.two-factor.reset', $user) }}" class="admin-card mt-6 max-w-2xl" x-on:submit="confirmSubmit($event, 'Reset two-factor authentication for this account?')">
            @csrf @method('DELETE')
            <p class="text-sm text-muted">If this administrator has lost their authenticator and recovery codes, reset two-factor authentication so they can enrol again.</p>
            <button type="submit" class="btn btn-outline btn-sm mt-4">Reset two-factor</button>
        </form>
    @endif
</x-layouts.admin>
