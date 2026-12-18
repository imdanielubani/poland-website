<x-layouts.site :seo="$seo" header="dark">
    <x-page.hero :eyebrow="$c['hero']['eyebrow']" :title="$c['hero']['title']" :lead="$c['hero']['lead']" :image="$c['hero']['image']"
                 :breadcrumbs="[['label' => 'About']]" />

    {{-- Who we are + overview --}}
    <section class="container-site section-y" aria-labelledby="who-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-ui.eyebrow :index="$c['who']['index']" data-reveal="fade">{{ $c['who']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="who-title" class="h2 mt-6" data-reveal="split">{{ $c['who']['title'] }}</h2>
                <div class="mt-8 max-w-2xl space-y-5 text-lg text-muted" data-reveal="fade">
                    @foreach ($c['who']['body'] as $p)<p>{{ $p }}</p>@endforeach
                </div>
            </div>
            <aside class="lg:col-span-4 lg:col-start-9" aria-label="Company overview">
                <div class="rounded-[var(--radius-card)] bg-surface p-7" data-reveal="fade">
                    <p class="eyebrow text-muted">Company overview</p>
                    <dl class="mt-6 divide-y divide-stone-mid">
                        @foreach ($c['overview'] as $row)
                            <div class="py-3.5">
                                <dt class="text-sm text-muted">{{ $row['label'] }}</dt>
                                <dd class="mt-1">{{ $row['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>
    </section>

    {{-- Corporate background --}}
    <section class="panel panel-surface section-y" aria-labelledby="background-title">
        <div class="container-site">
            <x-ui.eyebrow :index="$c['background']['index']" data-reveal="fade">{{ $c['background']['eyebrow'] }}</x-ui.eyebrow>
            <h2 id="background-title" class="h2 mt-6 max-w-3xl" data-reveal="split">{{ $c['background']['title'] }}</h2>
            <ol class="mt-14 grid gap-3 md:grid-cols-3" data-reveal="stagger">
                @foreach ($c['background']['milestones'] as $m)
                    <li class="flex flex-col rounded-[var(--radius-card)] bg-stone-light p-8">
                        <span class="font-[family-name:var(--font-grotesk)] text-4xl font-medium tracking-[-0.04em]">{{ $m['year'] }}</span>
                        <h3 class="mt-10 text-xl tracking-tight">{{ $m['title'] }}</h3>
                        <p class="mt-3 text-muted">{{ $m['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Philosophy --}}
    <section class="container-site section-y" aria-labelledby="philosophy-label">
        <x-ui.eyebrow id="philosophy-label" :index="$c['philosophy']['index']" data-reveal="fade">{{ $c['philosophy']['eyebrow'] }}</x-ui.eyebrow>
        <blockquote class="mt-8 max-w-6xl text-[length:clamp(1.75rem,1.1rem+2.4vw,3.4rem)] leading-[1.12] tracking-[-0.045em]" data-reveal="scrub-words">
            “{{ $c['philosophy']['quote'] }}”
        </blockquote>
        <p class="mt-10 max-w-2xl text-lg text-muted lg:ml-[41.66%]" data-reveal="fade">{{ $c['philosophy']['body'] }}</p>
    </section>

    {{-- Mission & vision --}}
    <section class="grid gap-[var(--panel-inset)] md:grid-cols-2 md:px-[var(--panel-inset)]" aria-label="Mission and vision">
        @foreach (['mission' => 'panel-ink', 'vision' => 'panel-lime'] as $key => $panel)
            <article class="panel {{ $panel }} !mx-0 max-md:!mx-[var(--panel-inset)] p-[var(--gutter)] py-16 md:py-20" data-reveal="fade">
                <p @class(['eyebrow', 'text-lime' => $key === 'mission'])>{{ $c[$key]['title'] }}</p>
                <p class="mt-10 text-[length:clamp(1.375rem,1.1rem+1vw,2rem)] leading-[1.25] tracking-[-0.03em]">{{ $c[$key]['text'] }}</p>
            </article>
        @endforeach
    </section>

    {{-- Values --}}
    <section class="container-site section-y" aria-labelledby="values-title">
        <x-ui.eyebrow :index="$c['values']['index']" data-reveal="fade">{{ $c['values']['eyebrow'] }}</x-ui.eyebrow>
        <h2 id="values-title" class="sr-only">{{ $c['values']['eyebrow'] }}</h2>
        <div class="rule-list mt-10" data-reveal="stagger">
            @foreach ($c['values']['items'] as $i => $v)
                <div class="grid gap-3 py-7 md:grid-cols-12 md:gap-8">
                    <span class="font-mono text-xs text-muted md:col-span-1">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="h3 md:col-span-4">{{ $v['title'] }}</h3>
                    <p class="text-lg text-muted md:col-span-6 md:col-start-7">{{ $v['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Approach --}}
    <section class="panel panel-ink section-y" aria-labelledby="approach-title">
        <div class="container-site">
            <x-ui.section-heading :eyebrow="$c['approach']['eyebrow']" :index="$c['approach']['index']" :title="$c['approach']['title']" align="stack" class="[&_.eyebrow]:text-lime" id="approach-title" />
            <div class="mt-14 grid gap-10 md:grid-cols-3" data-reveal="stagger">
                @foreach ($c['approach']['items'] as $i => $a)
                    <div class="border-t border-white/15 pt-8">
                        <span class="font-mono text-xs text-lime">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-6 text-2xl tracking-tight">{{ $a['title'] }}</h3>
                        <p class="mt-4 text-stone-light/70">{{ $a['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Long-term perspective --}}
    <section class="container-site section-y" aria-labelledby="longterm-title">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="reveal-mask aspect-[16/11] overflow-hidden rounded-[var(--radius-card)] lg:col-span-7" data-reveal="mask">
                <x-media.picture :name="$c['longterm']['image']" sizes="(min-width: 1024px) 55vw, 100vw" class="block h-full" data-parallax="0.08" />
            </div>
            <div class="lg:col-span-4 lg:col-start-9">
                <x-ui.eyebrow data-reveal="fade">{{ $c['longterm']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="longterm-title" class="h2 mt-6" data-reveal="split">{{ $c['longterm']['title'] }}</h2>
                <p class="mt-6 text-lg text-muted" data-reveal="fade">{{ $c['longterm']['text'] }}</p>
            </div>
        </div>
    </section>

    {{-- Responsible business --}}
    <section class="panel panel-light section-y" aria-labelledby="responsible-title">
        <div class="container-site">
            <x-ui.section-heading :eyebrow="$c['responsible']['eyebrow']" :index="$c['responsible']['index']" :title="$c['responsible']['title']" id="responsible-title" align="stack" />
            <div class="mt-14 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-reveal="stagger">
                @foreach ($c['responsible']['items'] as $r)
                    <div class="rounded-[var(--radius-card)] bg-surface p-7">
                        <h3 class="text-xl tracking-tight">{{ $r['title'] }}</h3>
                        <p class="mt-3 text-[0.9375rem] text-muted">{{ $r['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Registration information --}}
    <section class="container-site section-y" aria-labelledby="registration-title" id="registration">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-ui.eyebrow :index="$c['registration']['index']" data-reveal="fade">{{ $c['registration']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="registration-title" class="h2 mt-6" data-reveal="split">{{ $c['registration']['title'] }}</h2>
                <p class="mt-6 text-muted" data-reveal="fade">{{ $c['registration']['note'] }}</p>
                <x-ui.link :href="config('company.registry_url')" static class="mt-6 inline-flex items-center gap-2" target="_blank" rel="noopener noreferrer">
                    Official KRS search (Ministry of Justice)<span class="sr-only"> (opens in a new tab)</span>
                </x-ui.link>
            </div>
            <div class="lg:col-span-7 lg:col-start-6">
                <dl class="rule-list" data-reveal="stagger">
                    @foreach ([
                        'Full name' => config('company.legal_name'),
                        'Legal form' => 'Spółka z ograniczoną odpowiedzialnością (limited liability company)',
                        'KRS' => config('company.identifiers.krs'),
                        'NIP' => config('company.identifiers.nip'),
                        'REGON' => config('company.identifiers.regon'),
                        'Share capital' => config('company.share_capital.display'),
                        'Date of registration' => \Illuminate\Support\Carbon::parse(config('company.registered_on'))->format('j F Y'),
                    ] as $label => $value)
                        <div class="grid gap-1 py-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                            <dt class="text-sm text-muted">{{ $label }}</dt>
                            <dd class="font-medium">{{ $value }}</dd>
                        </div>
                    @endforeach
                    <div class="grid gap-1 py-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                        <dt class="text-sm text-muted">Registered activities (PKD 2025)</dt>
                        <dd>
                            <ul class="space-y-2">
                                @foreach (config('company.pkd') as $code => $pkd)
                                    <li class="grid grid-cols-[5rem_1fr] gap-3 text-[0.9375rem]">
                                        <span class="font-mono text-sm">{{ $code }}</span>
                                        <span>{{ $pkd['en'] }}@if ($pkd['main'])<x-ui.tag variant="lime" class="ml-2 align-middle">Principal</x-ui.tag>@endif</span>
                                    </li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="panel panel-surface section-y" aria-labelledby="faq-title">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-ui.eyebrow data-reveal="fade">Questions</x-ui.eyebrow>
                <h2 id="faq-title" class="h2 mt-6" data-reveal="split">Frequently asked questions.</h2>
            </div>
            <x-ui.accordion :items="$c['faq']" class="lg:col-span-8" />
        </div>
    </section>
</x-layouts.site>
