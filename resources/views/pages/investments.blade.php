<x-layouts.site :seo="$seo" header="dark">
    <x-page.hero :eyebrow="$c['hero']['eyebrow']" :title="$c['hero']['title']" :lead="$c['hero']['lead']" :image="$c['hero']['image']"
                 :breadcrumbs="[['label' => 'Investments & Development']]" />

    {{-- Editorial notice --}}
    <div class="container-site pt-10">
        <p class="flex max-w-4xl gap-4 rounded-[var(--radius-card)] border border-stone-mid bg-stone-light p-5 text-[0.9375rem] text-muted" role="note">
            <x-ui.tag class="shrink-0 self-start text-ink">Editorial</x-ui.tag>
            <span>{{ $c['notice'] }}</span>
        </p>
    </div>

    {{-- Philosophy --}}
    <section class="container-site section-y" aria-labelledby="philosophy-title">
        <x-ui.section-heading :eyebrow="$c['philosophy']['eyebrow']" :index="$c['philosophy']['index']" :title="$c['philosophy']['title']" id="philosophy-title" align="stack" class="max-w-5xl" />
        <div class="mt-14 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-reveal="stagger">
            @foreach ($c['philosophy']['principles'] as $i => $p)
                <div class="flex min-h-72 flex-col rounded-[var(--radius-card)] bg-surface p-7">
                    <span class="font-mono text-xs text-muted">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-auto pt-10 text-2xl tracking-tight">{{ $p['title'] }}</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">{{ $p['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Development approach (timeline) --}}
    <section class="panel panel-ink section-y" aria-labelledby="development-title">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32">
                    <x-ui.eyebrow class="text-lime" :index="$c['development']['index']" data-reveal="fade">{{ $c['development']['eyebrow'] }}</x-ui.eyebrow>
                    <h2 id="development-title" class="h2 mt-6" data-reveal="split">{{ $c['development']['title'] }}</h2>
                </div>
            </div>
            <ol class="timeline timeline--dark lg:col-span-6 lg:col-start-7" data-timeline>
                <span class="timeline__track" aria-hidden="true"><span class="timeline__progress" data-timeline-progress></span></span>
                @foreach ($c['development']['steps'] as $i => $step)
                    <li class="timeline__step" data-timeline-step>
                        <span class="timeline__dot" aria-hidden="true"></span>
                        <span class="font-mono text-xs text-muted-on-dark">Stage {{ $i + 1 }}</span>
                        <h3 class="h3 mt-2">{{ $step['title'] }}</h3>
                        <p class="mt-3 max-w-md text-stone-light/70">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Strategic opportunities --}}
    <section class="container-site section-y" aria-labelledby="opportunities-title">
        <x-ui.section-heading :eyebrow="$c['opportunities']['eyebrow']" :index="$c['opportunities']['index']" :title="$c['opportunities']['title']" :intro="$c['opportunities']['intro']" id="opportunities-title" />
        <div class="mt-14 grid gap-3 md:grid-cols-2" data-reveal="stagger">
            @foreach ($c['opportunities']['areas'] as $o)
                <a href="{{ route('activities.show', $o['slug']) }}" class="card group flex items-start justify-between gap-8 p-8 md:p-10">
                    <span>
                        <span class="block text-2xl tracking-tight">{{ $o['title'] }}</span>
                        <span class="mt-3 block max-w-md text-muted">{{ $o['text'] }}</span>
                    </span>
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-stone transition-colors duration-300 group-hover:bg-lime"><x-ui.icon name="arrow-up-right" class="size-4" /></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Growth --}}
    <section class="panel panel-surface section-y" aria-labelledby="growth-title">
        <div class="container-site grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-ui.eyebrow :index="$c['growth']['index']" data-reveal="fade">{{ $c['growth']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="growth-title" class="h2 mt-6" data-reveal="split">{{ $c['growth']['title'] }}</h2>
                <div class="mt-6 space-y-5 text-lg text-muted" data-reveal="fade">
                    @foreach ($c['growth']['body'] as $p)<p>{{ $p }}</p>@endforeach
                </div>
            </div>
            <div class="reveal-mask aspect-[4/3] overflow-hidden rounded-[var(--radius-card)] lg:col-span-6 lg:col-start-7" data-reveal="mask">
                <x-media.picture :name="$c['growth']['image']" sizes="(min-width: 1024px) 48vw, 100vw" class="block h-full" data-parallax="0.08" />
            </div>
        </div>
    </section>

    {{-- Risk --}}
    <section class="container-site section-y" aria-labelledby="risk-title">
        <x-ui.section-heading :eyebrow="$c['risk']['eyebrow']" :index="$c['risk']['index']" :title="$c['risk']['title']" id="risk-title" align="stack" />
        <div class="rule-list mt-12 grid md:grid-cols-2 md:gap-x-16" data-reveal="stagger">
            @foreach ($c['risk']['items'] as $r)
                <div class="py-7">
                    <h3 class="text-xl tracking-tight">{{ $r['title'] }}</h3>
                    <p class="mt-2 text-muted">{{ $r['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Long-term value --}}
    <section class="panel panel-lime section-y" aria-labelledby="value-label">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <x-ui.eyebrow id="value-label" data-reveal="fade">{{ $c['value']['eyebrow'] }}</x-ui.eyebrow>
                <blockquote class="mt-8 text-[length:clamp(1.6rem,1.1rem+2vw,3rem)] leading-[1.15] tracking-[-0.04em]" data-reveal="scrub-words">“{{ $c['value']['quote'] }}”</blockquote>
            </div>
            <ul class="space-y-3 self-end lg:col-span-4" data-reveal="stagger">
                @foreach ($c['value']['points'] as $pt)
                    <li class="flex gap-3 border-t border-ink/15 pt-3"><x-ui.icon name="check" class="mt-0.5 size-5 shrink-0" />{{ $pt }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="container-site section-y" aria-labelledby="faq-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-ui.eyebrow data-reveal="fade">Questions</x-ui.eyebrow>
                <h2 id="faq-title" class="h2 mt-6" data-reveal="split">Frequently asked questions.</h2>
            </div>
            <x-ui.accordion :items="$c['faq']" class="lg:col-span-8" />
        </div>
    </section>

    @include('partials.cta', ['title' => 'Propose a business opportunity.', 'text' => 'Opportunities related to our registered business areas can be submitted through the enquiry form. Please include a concise description and the relevant business area.'])
</x-layouts.site>
