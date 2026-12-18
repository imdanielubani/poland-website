@props([
    'eyebrow' => null,
    'title',
    'lead' => null,
    'image' => null,
    'breadcrumbs' => [],
    'tags' => [],
])
{{-- Inner-page hero. With an image it becomes a dark panel with a masked image reveal; without, a light editorial header. --}}
@if ($image)
    <section class="page-hero panel panel-ink mt-[var(--panel-inset)]" aria-labelledby="page-title">
        <div class="hero__media" data-hero-media>
            <x-media.picture :name="$image" alt="" eager class="block h-full w-full" data-parallax="0.1" />
            <div class="hero__shade" aria-hidden="true"></div>
        </div>
        <div class="container-site relative flex min-h-[min(78svh,46rem)] flex-col justify-end pb-12 pt-[calc(var(--header-h)+3rem)] md:pb-16">
            <x-ui.breadcrumbs :items="$breadcrumbs" class="mb-auto pb-10 text-stone-light" data-hero-item />
            @if ($eyebrow)<x-ui.eyebrow class="text-lime" data-hero-item>{{ $eyebrow }}</x-ui.eyebrow>@endif
            <h1 id="page-title" class="h1 mt-6 max-w-5xl" data-hero-title>{{ $title }}</h1>
            @if ($lead)<p class="lead mt-6 max-w-2xl text-stone-light/80" data-hero-item>{{ $lead }}</p>@endif
            @if ($tags)
                <div class="mt-8 flex flex-wrap gap-2" data-hero-item>
                    @foreach ($tags as $tag)<x-ui.tag class="text-stone-light/80">{{ $tag }}</x-ui.tag>@endforeach
                </div>
            @endif
            {{ $slot }}
        </div>
    </section>
@else
    <section class="container-site pb-12 pt-[calc(var(--header-h)+3.5rem)] md:pb-16 md:pt-[calc(var(--header-h)+5rem)]" aria-labelledby="page-title">
        <x-ui.breadcrumbs :items="$breadcrumbs" class="mb-12 text-muted" data-hero-item />
        @if ($eyebrow)<x-ui.eyebrow data-hero-item>{{ $eyebrow }}</x-ui.eyebrow>@endif
        <h1 id="page-title" class="h1 mt-6 max-w-5xl" data-hero-title>{{ $title }}</h1>
        @if ($lead)<p class="lead mt-6 max-w-2xl text-muted" data-hero-item>{{ $lead }}</p>@endif
        {{ $slot }}
    </section>
@endif
