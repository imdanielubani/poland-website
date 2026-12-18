<x-layouts.auth title="Sign in">
    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="field-label" for="email">Email address</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <div>
            <label class="field-label" for="password">Password</label>
            <input class="field" id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <label class="flex items-center gap-3 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-moss"> Keep me signed in on this device</label>
        <div class="flex items-center justify-between gap-4 pt-2">
            <x-ui.button type="submit">Sign in</x-ui.button>
            <a class="link-u-static text-sm" href="{{ route('admin.password.request') }}">Forgot password?</a>
        </div>
    </form>
</x-layouts.auth>
