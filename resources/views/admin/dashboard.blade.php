<x-layouts.admin title="Dashboard">
    <div class="admin-card max-w-2xl">
        <p class="text-lg">Welcome, {{ auth()->user()->name }}.</p>
        <p class="mt-2 text-muted">Use the navigation to manage the website. @unless (auth()->user()->hasTwoFactorEnabled()) <a class="link-u-static text-ink" href="{{ route('admin.account.security') }}">Turn on two-factor authentication</a> to protect your account. @endunless</p>
    </div>
</x-layouts.admin>
