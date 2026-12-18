@props(['title', 'actions' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('app.name') }} administration</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-stone text-ink antialiased" x-data="{ nav: false }">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-lime focus:px-4 focus:py-2">Skip to content</a>
    <div class="admin-shell">
        <aside class="bg-ink text-stone-light lg:sticky lg:top-0 lg:h-svh lg:overflow-y-auto" aria-label="Administration">
            <div class="flex items-center justify-between p-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <x-brand.monogram class="size-8 text-lime" />
                    <span class="font-mono text-[0.6875rem] uppercase tracking-[0.14em] text-muted-on-dark">Admin</span>
                </a>
                <button type="button" class="rounded-full border border-white/15 px-3 py-1.5 text-sm lg:hidden" @click="nav = !nav" :aria-expanded="nav" aria-controls="admin-nav">Menu</button>
            </div>
            <nav id="admin-nav" class="admin-nav px-3 pb-6 max-lg:hidden" :class="{ 'max-lg:hidden': !nav }">
                @foreach (config('admin.navigation') as $group => $items)
                    @php $visible = collect($items)->filter(fn ($i) => Route::has($i[1]) && auth()->user()->hasPermission($i[2])); @endphp
                    @if ($visible->isNotEmpty())
                        <p class="admin-nav__group">{{ $group }}</p>
                        @foreach ($visible as [$label, $routeName])
                            @php $section = Str::beforeLast($routeName, '.'); $active = request()->routeIs($routeName) || ($section !== 'admin' && request()->routeIs($section.'.*')); @endphp
                            <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    @endif
                @endforeach
                <p class="admin-nav__group">Account</p>
                <a href="{{ route('admin.account.security') }}" @if (request()->routeIs('admin.account.*')) aria-current="page" @endif>Security</a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left hover:text-lime">Sign out</button>
                </form>
            </nav>
        </aside>
        <div class="min-w-0">
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-mid px-5 py-5 md:px-10">
                <h1 class="text-2xl tracking-tight md:text-3xl">{{ $title }}</h1>
                <div class="flex flex-wrap items-center gap-3">
                    {{ $actions }}
                    <span class="hidden text-sm text-muted md:inline">{{ auth()->user()->name }} · {{ auth()->user()->role?->name }}</span>
                </div>
            </header>
            <main id="admin-main" class="px-5 py-8 md:px-10">
                @if (session('status'))
                    <p class="mb-6 rounded-xl bg-lime-pale p-4 text-sm" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-error/30 bg-surface p-4 text-sm" role="alert">
                        <p class="font-medium text-error">Please correct the following:</p>
                        <ul class="mt-2 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
