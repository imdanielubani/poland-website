@php($a = $activity)
<x-layouts.site :seo="$seo" header="dark">
    <x-page.hero :eyebrow="$a['name']" :title="$a['hero_title']" :lead="$a['hero_lead']" :image="$a['image']"
                 :breadcrumbs="[['label' => 'Business Activities', 'url' => route('activities.index')], ['label' => $a['name']]]"
                 :tags="array_merge([($a['status'] ?? 'registered') === 'principal' ? 'Principal registered activity' : 'Registered area of activity'], array_map(fn ($c) => 'PKD '.$c, $a['pkd']))" />

    {{-- Introduction --}}
    <section class="container-site section-y" aria-labelledby="intro-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-ui.eyebrow index="01" data-reveal="fade">Introduction</x-ui.eyebrow>
                <h2 id="intro-title" class="sr-only">Introduction to {{ $a['name'] }}</h2>
            </div>
            <div class="lg:col-span-8">
                <p class="text-[length:clamp(1.375rem,1.05rem+1.2vw,2.1rem)] leading-[1.25] tracking-[-0.03em]" data-reveal="scrub-words">{{ $a['intro'][0] }}</p>
                @foreach (array_slice($a['intro'], 1) as $p)
                    <p class="mt-8 max-w-2xl text-lg text-muted" data-reveal="fade">{{ $p }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Registered scope --}}
    <section class="panel panel-surface section-y" aria-labelledby="scope-title">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-ui.eyebrow index="02" data-reveal="fade">Business activity</x-ui.eyebrow>
                <h2 id="scope-title" class="h2 mt-6" data-reveal="split">{{ $a['scope']['title'] }}</h2>
                <dl class="mt-10 space-y-4" data-reveal="fade">
                    @foreach ($a['pkd'] as $code)
                        <div class="rounded-[var(--radius-card)] bg-stone-light p-5">
                            <dt class="font-mono text-sm">PKD {{ $code }}</dt>
                            <dd class="mt-1 text-[0.9375rem] text-muted">{{ config('company.pkd')[$code]['en'] ?? '' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <ul class="rule-list self-end lg:col-span-6 lg:col-start-7" data-reveal="stagger">
                @foreach ($a['scope']['items'] as $i => $item)
                    <li class="flex items-baseline gap-6 py-5 text-lg">
                        <span class="font-mono text-xs text-muted">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Approach --}}
    <section class="container-site section-y" aria-labelledby="approach-title">
        <x-ui.section-heading eyebrow="Our approach" index="03" title="How RAVHOLD approaches this area." id="approach-title" align="stack" />
        <div @class(['mt-14 grid gap-3 sm:grid-cols-2', 'lg:grid-cols-4' => count($a['approach']) === 4, 'lg:grid-cols-3' => count($a['approach']) !== 4]) data-reveal="stagger">
            @foreach ($a['approach'] as $i => $item)
                <div class="flex flex-col rounded-[var(--radius-card)] bg-surface p-7">
                    <span class="grid size-10 place-items-center rounded-full bg-lime font-mono text-xs">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-12 text-xl tracking-tight">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Business context --}}
    <section class="panel panel-ink section-y" aria-labelledby="context-title">
        <div class="container-site grid items-center gap-12 lg:grid-cols-12">
            <figure class="lg:col-span-6">
                <div class="reveal-mask aspect-[4/3] overflow-hidden rounded-[var(--radius-card)]" data-reveal="mask">
                    <x-media.picture :name="$a['image']" sizes="(min-width: 1024px) 48vw, 100vw" class="block h-full" data-parallax="0.08" />
                </div>
                <figcaption class="mt-4 text-sm text-muted-on-dark">{{ $a['caption'] }}</figcaption>
            </figure>
            <div class="lg:col-span-5 lg:col-start-8">
                <x-ui.eyebrow class="text-lime" index="04" data-reveal="fade">Business context</x-ui.eyebrow>
                <h2 id="context-title" class="h2 mt-6" data-reveal="split">{{ $a['context']['title'] }}</h2>
                <div class="mt-6 space-y-5 text-lg text-stone-light/75" data-reveal="fade">
                    @foreach ($a['context']['paragraphs'] as $p)<p>{{ $p }}</p>@endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Considerations + FAQ --}}
    <section class="container-site section-y" aria-labelledby="considerations-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <aside class="lg:col-span-5" aria-labelledby="considerations-title">
                <div class="rounded-[var(--radius-card)] bg-sand p-8 md:p-10 lg:sticky lg:top-28" data-reveal="fade">
                    <p class="eyebrow">Scope and compliance</p>
                    <h2 id="considerations-title" class="mt-5 text-2xl tracking-tight">Important information</h2>
                    <ul class="mt-6 space-y-4">
                        @foreach ($a['considerations'] as $note)
                            <li class="flex gap-3 text-[0.9375rem] leading-relaxed"><x-ui.icon name="check" class="mt-0.5 size-5 shrink-0" />{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            </aside>
            <div class="lg:col-span-7">
                <x-ui.eyebrow index="05" data-reveal="fade">Questions</x-ui.eyebrow>
                <h2 class="h2 mt-6" data-reveal="split">Frequently asked questions.</h2>
                <x-ui.accordion :items="$a['faq']" class="mt-10" />
            </div>
        </div>
    </section>

    {{-- Related activities --}}
    <section class="container-site pb-[var(--section-y)]" aria-labelledby="related-title">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <h2 id="related-title" class="h3" data-reveal="fade">Related business activities</h2>
            <x-ui.link :href="route('activities.index')" static>All business activities</x-ui.link>
        </div>
        <div class="mt-8 grid gap-3 md:grid-cols-3" data-reveal="stagger">
            @foreach ($related as $r)
                <a href="{{ route('activities.show', $r['slug']) }}" class="card group flex items-center gap-5 p-4">
                    <div class="card-media size-20 shrink-0 rounded-xl"><x-media.picture :name="$r['image']" alt="" sizes="5rem" class="block h-full" /></div>
                    <div class="min-w-0">
                        <p class="text-lg leading-snug tracking-tight">{{ $r['name'] }}</p>
                        <p class="mt-1 font-mono text-[0.6875rem] text-muted">PKD {{ implode(' · ', $r['pkd']) }}</p>
                    </div>
                    <x-ui.icon name="arrow-up-right" class="ml-auto size-5 shrink-0 transition-transform duration-300 group-hover:rotate-45" />
                </a>
            @endforeach
        </div>
    </section>

    @include('partials.cta', ['title' => $a['cta']['title'], 'text' => $a['cta']['text'], 'area' => $a['slug']])
</x-layouts.site>
