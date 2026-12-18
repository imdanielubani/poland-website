<x-layouts.auth title="Reset your password">
    <p class="text-sm text-muted">Enter the email address of your administrator account. If the account is active, we will send a reset link.</p>
    <form method="POST" action="{{ route('admin.password.email') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label class="field-label" for="email">Email address</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <div class="flex items-center justify-between gap-4">
            <x-ui.button type="submit">Send reset link</x-ui.button>
            <a class="link-u-static text-sm" href="{{ route('admin.login') }}">Back to sign in</a>
        </div>
    </form>
</x-layouts.auth>
