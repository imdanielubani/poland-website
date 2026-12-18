@props(['seo', 'header' => 'light', 'breadcrumbs' => []])
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    @include('partials.head', ['seo' => $seo])
    <script @cspNonce>(function (d) {
        d.classList.replace('no-js', 'js');
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            d.classList.add('motion-ok');
            try { if (sessionStorage.getItem('rh:transition')) d.classList.add('is-arriving'); } catch (e) {}
            setTimeout(function () { if (!window.__motionReady) d.classList.remove('motion-ok'); }, 3500);
        }
    })(document.documentElement);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-stone text-ink" data-header="{{ $header }}">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-lime focus:px-5 focus:py-3 focus:text-ink">Skip to main content</a>

    <div class="scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div>
    @include('partials.header')

    <main id="main" tabindex="-1" class="outline-none">
        {{ $slot }}
    </main>

    @include('partials.footer')
    @include('partials.consent')
    <div class="page-transition" data-page-transition aria-hidden="true">
        <x-brand.monogram class="size-14 text-lime" />
    </div>
    @stack('body')
</body>
</html>
