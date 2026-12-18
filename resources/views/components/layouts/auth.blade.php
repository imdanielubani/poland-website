@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · {{ config('app.name') }} administration</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-svh bg-ink text-ink antialiased">
    <main class="grid min-h-svh place-items-center p-4">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-center gap-3 text-stone-light">
                <x-brand.monogram class="size-9 text-lime" />
                <span class="font-mono text-xs uppercase tracking-[0.14em] text-muted-on-dark">Administration</span>
            </div>
            <div class="rounded-[1.5rem] bg-stone-light p-8 md:p-10">
                <h1 class="text-2xl tracking-tight">{{ $title }}</h1>
                @if (session('status'))
                    <p class="mt-5 rounded-xl bg-lime-pale p-4 text-sm" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="mt-5 rounded-xl bg-surface p-4 text-sm text-error" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <div class="mt-7">{{ $slot }}</div>
            </div>
            <p class="mt-6 text-center text-xs text-muted-on-dark">Authorised personnel only. Activity is logged.</p>
        </div>
    </main>
</body>
</html>
