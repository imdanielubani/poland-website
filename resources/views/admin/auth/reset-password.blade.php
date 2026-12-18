<x-layouts.auth title="Choose a new password">
    <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label class="field-label" for="email">Email address</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username">
        </div>
        <div>
            <label class="field-label" for="password">New password</label>
            <input class="field" id="password" name="password" type="password" required autocomplete="new-password" aria-describedby="password-help">
            <p id="password-help" class="mt-2 text-xs text-muted">At least {{ config('admin.password_min') }} characters, with upper- and lower-case letters, numbers and symbols.</p>
        </div>
        <div>
            <label class="field-label" for="password_confirmation">Confirm new password</label>
            <input class="field" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
        <x-ui.button type="submit">Reset password</x-ui.button>
    </form>
</x-layouts.auth>
