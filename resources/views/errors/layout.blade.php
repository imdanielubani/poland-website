{{--
    Standalone error layout. Deliberately avoids database access and view
    composers so it renders even when the application is degraded.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title') — RAVHOLD</title>
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="bg-stone text-ink">
    <main class="panel panel-ink m-[var(--panel-inset)] flex min-h-[calc(100dvh-2*var(--panel-inset))] flex-col">
        <div class="container-site flex h-[var(--header-h)] items-center">
            <a href="/" aria-label="RAVHOLD — home" class="text-stone-light [--logo-mark:var(--color-lime)]"><x-brand.logo class="h-9 w-auto" /></a>
        </div>
        <div class="container-site my-auto grid gap-10 py-16 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <p class="eyebrow text-lime">Error @yield('code')</p>
                <h1 class="h1 mt-6">@yield('title')</h1>
                <p class="lead mt-6 max-w-xl text-muted-on-dark">@yield('message')</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="/" class="btn btn-lime"><span class="btn-label"><span>Return to the homepage</span></span><span class="btn-chip" aria-hidden="true"><x-ui.icon name="arrow" class="size-4" /></span></a>
                    @hasSection('secondary')
                        @yield('secondary')
                    @endif
                </div>
            </div>
            <p class="select-none text-right font-[family-name:var(--font-grotesk)] text-[length:clamp(6rem,19vw,17rem)] font-semibold leading-none tracking-[-0.06em] text-lime-soft lg:col-span-5" aria-hidden="true">@yield('code')</p>
        </div>
    </main>
</body>
</html>
