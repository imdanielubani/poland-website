<x-layouts.site :seo="$seo" header="dark">
    <x-page.hero :eyebrow="$c['hero']['eyebrow']" :title="$c['hero']['title']" :lead="$c['hero']['lead']" :image="$c['hero']['image']" :breadcrumbs="[['label' => 'Careers']]" />

    <section class="container-site section-y" aria-labelledby="philosophy-title">
        <x-ui.eyebrow :index="$c['philosophy']['index']" data-reveal="fade">{{ $c['philosophy']['eyebrow'] }}</x-ui.eyebrow>
        <h2 id="philosophy-title" class="h2 mt-6 max-w-4xl" data-reveal="split">{{ $c['philosophy']['title'] }}</h2>
        <div class="mt-14 grid gap-3 md:grid-cols-2 lg:grid-cols-4" data-reveal="stagger">
            @foreach ($c['philosophy']['points'] as $i => $p)
                <article class="flex flex-col rounded-[var(--radius-card)] bg-surface p-7">
                    <span class="font-mono text-xs text-muted">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-10 text-xl tracking-tight">{{ $p['title'] }}</h3>
                    <p class="mt-3 text-muted">{{ $p['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="panel panel-ink section-y" aria-labelledby="areas-title">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-ui.eyebrow :index="$c['opportunities']['index']" class="text-lime" data-reveal="fade">{{ $c['opportunities']['eyebrow'] }}</x-ui.eyebrow>
                <h2 id="areas-title" class="h2 mt-6" data-reveal="split">{{ $c['opportunities']['title'] }}</h2>
                <p class="mt-6 text-lg text-muted-on-dark" data-reveal="fade">{{ $c['opportunities']['text'] }}</p>
            </div>
            <ul class="lg:col-span-6 lg:col-start-7 divide-y divide-white/10 border-y border-white/10" data-reveal="stagger">
                @foreach ($categories as $label)
                    <li class="flex items-center justify-between py-5 text-xl tracking-tight">{{ $label }}<x-ui.icon name="arrow" class="size-4 text-lime" /></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="container-site section-y" aria-labelledby="vacancies-title">
        <x-ui.eyebrow :index="$c['vacancies']['index']" data-reveal="fade">{{ $c['vacancies']['eyebrow'] }}</x-ui.eyebrow>
        <h2 id="vacancies-title" class="h2 mt-6" data-reveal="split">{{ $c['vacancies']['title'] }}</h2>
        @if ($vacancies->isEmpty())
            <p class="mt-8 max-w-2xl rounded-[var(--radius-card)] bg-surface p-7 text-lg text-muted" data-reveal="fade">{{ $c['vacancies']['empty'] }}</p>
        @else
            <ul class="rule-list mt-10" data-reveal="row">
                @foreach ($vacancies as $v)
                    <li>
                        <a href="{{ route('careers.show', $v->slug) }}" class="group grid gap-2 py-7 md:grid-cols-12 md:items-center">
                            <span class="h3 md:col-span-6 group-hover:underline decoration-1 underline-offset-4">{{ $v->title }}</span>
                            <span class="text-muted md:col-span-3">{{ $v->categoryLabel() }}</span>
                            <span class="text-sm text-muted md:col-span-2">{{ collect([$v->employment_type, $v->work_mode])->filter()->map(fn ($x) => ucfirst(str_replace('-', ' ', $x)))->implode(' · ') }}</span>
                            <x-ui.icon name="arrow" class="size-5 md:col-span-1 md:justify-self-end" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @if ($acceptSpeculative)
        <section id="apply" class="panel panel-surface section-y scroll-mt-24" aria-labelledby="apply-title">
            <div class="container-site grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-ui.eyebrow :index="$c['apply']['index']">{{ $c['apply']['eyebrow'] }}</x-ui.eyebrow>
                    <h2 id="apply-title" class="h2 mt-6">{{ $c['apply']['title'] }}</h2>
                    <p class="mt-6 text-muted">{{ $c['apply']['text'] }}</p>
                </div>
                <div class="lg:col-span-7 lg:col-start-6">
                    @include('pages.careers._form')
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
