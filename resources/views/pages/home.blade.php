<x-layouts.site :seo="$seo" header="dark">
    {{-- ───────────── Hero ───────────── --}}
    <section class="hero panel panel-ink mt-[var(--panel-inset)]" aria-labelledby="hero-title">
        <div class="hero__media" data-hero-media>
            <x-media.picture :name="$c['hero']['image']" alt="" eager sizes="100vw" class="block h-full w-full" data-parallax="0.12" />
            <div class="hero__shade" aria-hidden="true"></div>
        </div>

        <div class="container-site relative flex min-h-[min(100svh,64rem)] flex-col pb-6 pt-[calc(var(--header-h)+4rem)] md:pb-10">
            <div class="my-auto max-w-5xl py-10">
                <x-ui.eyebrow class="text-lime" data-hero-item>{{ $c['hero']['eyebrow'] }}</x-ui.eyebrow>
                <h1 id="hero-title" class="display mt-7" data-hero-title>{{ $c['hero']['title'] }}</h1>
                <p class="lead mt-8 max-w-2xl text-stone-light/80" data-hero-item>{{ $c['hero']['lead'] }}</p>
                <div class="mt-10 flex flex-wrap gap-3" data-hero-item>
                    <x-ui.button :href="route('activities.index')" variant="lime">{{ $c['hero']['primary'] }}</x-ui.button>
                    <x-ui.button :href="route('contact')" variant="outline" class="text-stone-light">{{ $c['hero']['secondary'] }}</x-ui.button>
                </div>
            </div>

            <dl class="grid gap-2 sm:grid-cols-3" data-hero-facts>
                @foreach ($c['hero']['facts'] as $fact)
                    <div class="hero__fact" data-hero-item>
                        <dt class="order-2 mt-3 max-w-[16rem] text-sm text-stone-light/70">{{ $fact['label'] }}</dt>
                        <dd class="order-1 font-[family-name:var(--font-grotesk)] text-5xl font-medium tracking-[-0.04em] md:text-6xl">
                            <span data-count="{{ $fact['value'] }}">{{ $fact['value'] }}</span>{{ $fact['suffix'] }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- ───────────── Statement ───────────── --}}
    <section class="container-site section-y" aria-labelledby="statement-label">
        <x-ui.eyebrow id="statement-label" data-reveal="fade">{{ $c['statement']['eyebrow'] }}</x-ui.eyebrow>
        <p class="mt-8 max-w-6xl text-[length:clamp(1.75rem,1.1rem+2.6vw,3.6rem)] leading-[1.12] tracking-[-0.045em]" data-reveal="scrub-words">
            {{ $c['statement']['text'] }}
        </p>
    </section>

    {{-- ───────────── Company overview ───────────── --}}
    <section class="panel panel-surface section-y" aria-labelledby="overview-title">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <x-ui.eyebrow :index="$c['overview']['index']" data-reveal="fade">{{ $c['overview']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="overview-title" class="h2 mt-6" data-reveal="split">{{ $c['overview']['title'] }}</h2>
                <div class="mt-8 space-y-5 text-lg text-muted" data-reveal="fade">
                    @foreach ($c['overview']['body'] as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
                <dl class="rule-list mt-10" data-reveal="stagger">
                    @foreach ($c['overview']['facts'] as $f)
                        <div class="grid grid-cols-[10rem_1fr] gap-4 py-4 text-[0.9375rem] sm:grid-cols-[12rem_1fr]">
                            <dt class="eyebrow !text-[0.6875rem] text-muted before:hidden">{{ $f['label'] }}</dt>
                            <dd>{{ $f['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <x-ui.button :href="route('about')" class="mt-10" data-reveal="fade">{{ $c['overview']['cta'] }}</x-ui.button>
            </div>
            <figure class="lg:col-span-6">
                <div class="reveal-mask aspect-[4/5] overflow-hidden rounded-[var(--radius-card)] lg:sticky lg:top-28" data-reveal="mask">
                    <x-media.picture :name="$c['overview']['image']" sizes="(min-width: 1024px) 45vw, 100vw" class="block h-full" data-parallax="0.08" />
                </div>
                <figcaption class="mt-4 max-w-sm text-sm text-muted">{{ $c['overview']['caption'] }}</figcaption>
            </figure>
        </div>
    </section>

    {{-- ───────────── Business activities index ───────────── --}}
    <section class="container-site section-y" aria-labelledby="activities-title">
        <x-ui.section-heading :eyebrow="$c['activities']['eyebrow']" :index="$c['activities']['index']" :title="$c['activities']['title']" :intro="$c['activities']['intro']" id="activities-title" />

        <ol class="activity-index mt-14 md:mt-20" x-data="{ hover: null }" @mouseleave="hover = null">
            @foreach ($activities as $i => $a)
                <li data-reveal="row">
                    <a href="{{ route('activities.show', $a['slug']) }}" class="activity-index__row group" @mouseenter="hover = {{ $i }}" @focus="hover = {{ $i }}">
                        <span class="font-mono text-xs text-muted">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="activity-index__name">{{ $a['name'] }}</span>
                        <span class="hidden max-w-md text-[0.9375rem] text-muted md:block">{{ $a['short'] }}</span>
                        <span class="activity-index__codes font-mono text-[0.6875rem] tracking-[0.08em] text-muted">PKD {{ implode(' · ', $a['pkd']) }}</span>
                        <span class="activity-index__arrow" aria-hidden="true"><x-ui.icon name="arrow-up-right" class="size-5" /></span>
                    </a>
                    <div class="activity-index__preview" :class="hover === {{ $i }} && 'is-visible'" aria-hidden="true">
                        <x-media.picture :name="$a['image']" alt="" sizes="22rem" class="block h-full" />
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="mt-12" data-reveal="fade">
            <x-ui.link :href="route('activities.index')" static>{{ $c['activities']['cta'] }}</x-ui.link>
        </div>
    </section>

    {{-- ───────────── Focus areas: stacked feature panels ───────────── --}}
    <section aria-label="Focus areas" class="feature-stack">
        @foreach ($c['features'] as $i => $f)
            <article @class(['feature-stack__card panel', 'panel-ink' => $f['theme'] === 'ink', 'panel-light' => $f['theme'] === 'light', 'panel-sand' => $f['theme'] === 'sand']) style="--i: {{ $i }}" data-stack-card>
                <div class="container-site grid min-h-[min(88svh,52rem)] items-center gap-10 py-14 lg:grid-cols-12 lg:py-20">
                    <div class="lg:col-span-5">
                        <x-ui.eyebrow @class(['text-lime' => $f['theme'] === 'ink'])>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }} / {{ $f['eyebrow'] }}</x-ui.eyebrow>
                        <h2 class="h1 mt-6">{{ $f['title'] }}</h2>
                        <p @class(['mt-6 text-lg', 'text-stone-light/75' => $f['theme'] === 'ink', 'text-muted' => $f['theme'] !== 'ink'])>{{ $f['text'] }}</p>
                        <ul class="mt-8 space-y-2.5">
                            @foreach ($f['points'] as $pt)
                                <li class="flex items-center gap-3 text-[0.9375rem]"><span @class(['size-1.5 rounded-full', 'bg-lime' => $f['theme'] === 'ink', 'bg-ink' => $f['theme'] !== 'ink'])></span>{{ $pt }}</li>
                            @endforeach
                        </ul>
                        <x-ui.button :href="route('activities.show', $f['slug'])" :variant="$f['theme'] === 'ink' ? 'lime' : 'dark'" class="mt-10">Learn more</x-ui.button>
                    </div>
                    <div class="lg:col-span-6 lg:col-start-7">
                        <div class="aspect-[4/3] overflow-hidden rounded-[var(--radius-card)]">
                            <x-media.picture :name="$f['image']" sizes="(min-width: 1024px) 45vw, 100vw" class="block h-full" data-parallax="0.06" />
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    {{-- ───────────── Other professional activities ───────────── --}}
    <section class="container-site section-y" aria-labelledby="professional-title">
        <x-ui.section-heading :eyebrow="$c['professional']['eyebrow']" :index="$c['professional']['index']" :title="$c['professional']['title']" id="professional-title" align="stack" />
        <div class="mt-14 grid gap-3 md:grid-cols-3" data-reveal="stagger">
            @foreach ($c['professional']['items'] as $item)
                <a href="{{ route('activities.show', $item['slug']) }}" class="card group flex min-h-72 flex-col justify-between p-8">
                    <span class="flex items-start justify-between gap-6">
                        <span class="h3">{{ $item['title'] }}</span>
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-stone transition-colors duration-300 group-hover:bg-lime"><x-ui.icon name="arrow-up-right" class="size-4" /></span>
                    </span>
                    <span class="mt-10 text-muted">{{ $item['text'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ───────────── Values ───────────── --}}
    <section class="panel panel-ink section-y" aria-labelledby="values-title">
        <div class="ambient" data-ambient aria-hidden="true"></div>
        <div class="container-site">
            <x-ui.section-heading :eyebrow="$c['values']['eyebrow']" :index="$c['values']['index']" :title="$c['values']['title']" id="values-title" align="stack" class="[&_.eyebrow]:text-lime" />
            <div class="mt-14 grid gap-px overflow-hidden rounded-[var(--radius-card)] bg-white/10 sm:grid-cols-2 lg:grid-cols-4" data-reveal="stagger">
                @foreach ($c['values']['items'] as $i => $v)
                    <div class="value-card bg-ink p-8 md:p-10">
                        <span class="font-mono text-xs text-lime">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="h3 mt-16">{{ $v['title'] }}</h3>
                        <p class="mt-4 text-stone-light/70">{{ $v['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────────── Business development philosophy (timeline) ───────────── --}}
    <section class="container-site section-y" aria-labelledby="philosophy-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32">
                    <x-ui.eyebrow :index="$c['philosophy']['index']" data-reveal="fade">{{ $c['philosophy']['eyebrow'] }}</x-ui.eyebrow>
                    <h2 id="philosophy-title" class="h2 mt-6" data-reveal="split">{{ $c['philosophy']['title'] }}</h2>
                    <p class="lead mt-6 text-muted" data-reveal="fade">{{ $c['philosophy']['intro'] }}</p>
                    <x-ui.button :href="route('investments')" class="mt-10" data-reveal="fade">{{ $c['philosophy']['cta'] }}</x-ui.button>
                </div>
            </div>
            <ol class="timeline lg:col-span-6 lg:col-start-7" data-timeline>
                <span class="timeline__track" aria-hidden="true"><span class="timeline__progress" data-timeline-progress></span></span>
                @foreach ($c['philosophy']['steps'] as $i => $step)
                    <li class="timeline__step" data-timeline-step>
                        <span class="timeline__dot" aria-hidden="true"></span>
                        <span class="font-mono text-xs text-muted">Stage {{ $i + 1 }}</span>
                        <h3 class="h3 mt-2">{{ $step['title'] }}</h3>
                        <p class="mt-3 max-w-md text-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ───────────── Insights (only when articles are published) ───────────── --}}
    @if ($articles->isNotEmpty())
        <section class="container-site pb-[var(--section-y)]" aria-labelledby="insights-title">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <x-ui.eyebrow :index="$c['insights']['index']" data-reveal="fade">{{ $c['insights']['eyebrow'] }}</x-ui.eyebrow>
                    <h2 id="insights-title" class="h2 mt-6" data-reveal="split">{{ $c['insights']['title'] }}</h2>
                </div>
                <x-ui.link :href="route('insights.index')" static>{{ $c['insights']['cta'] }}</x-ui.link>
            </div>
            <div class="mt-12 grid gap-3 md:grid-cols-3" data-reveal="stagger">
                @foreach ($articles as $article)
                    <x-insights.card :article="$article" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ───────────── Call to action ───────────── --}}
    <section class="panel panel-sand section-y" aria-labelledby="cta-title">
        <div class="container-site grid gap-10 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <x-ui.eyebrow data-reveal="fade">{{ $c['cta']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="cta-title" class="h1 mt-6" data-reveal="split">{{ $c['cta']['title'] }}</h2>
                <p class="lead mt-6 max-w-2xl text-ink/70" data-reveal="fade">{{ $c['cta']['text'] }}</p>
            </div>
            <div class="lg:col-span-4 lg:text-right" data-reveal="fade">
                <x-ui.button :href="route('contact')">{{ $c['cta']['button'] }}</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.site>
