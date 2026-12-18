<x-layouts.site :seo="$seo">
    <article aria-labelledby="page-title">
        <header class="container-site pb-10 pt-[calc(var(--header-h)+3.5rem)] md:pt-[calc(var(--header-h)+5rem)]">
            <x-ui.breadcrumbs :items="[['label' => 'Insights', 'url' => route('insights.index')], ['label' => $article->category_name, 'url' => $article->category ? route('insights.category', $article->category) : null], ['label' => $article->title]]" data-hero-item />
            <p class="mt-10 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[0.6875rem] uppercase tracking-[0.1em]" data-hero-item>
                <span @class(['rounded-full px-3 py-1', 'bg-lime' => $article->type === 'announcement', 'bg-surface' => $article->type !== 'announcement'])>{{ $article->typeLabel() }}</span>
                <span class="text-muted">{{ $article->category_name }}</span>
            </p>
            <h1 id="page-title" class="h1 mt-6 max-w-5xl" data-hero-title>{{ $article->title }}</h1>
            <p class="lead mt-6 max-w-3xl text-muted" data-hero-item>{{ $article->excerpt }}</p>
            <p class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted" data-hero-item>
                <span>By {{ config('company.name') }}</span>
                <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('j F Y') }}</time>
                <span>{{ $article->reading_minutes }} min read</span>
            </p>
        </header>

        <figure class="container-site">
            <div class="card-media aspect-[21/9] overflow-hidden rounded-[var(--radius-panel)]" data-reveal="mask">
                <x-media.picture :name="$article->image ?: 'news-default'" alt="" eager sizes="100vw" class="block h-full" />
            </div>
        </figure>

        <div class="container-site grid gap-12 py-16 md:py-24 lg:grid-cols-12">
            <aside class="order-2 lg:order-1 lg:col-span-3" aria-label="Share this article">
                <div class="lg:sticky lg:top-[calc(var(--header-h)+2rem)]" x-data="{ copied: false }">
                    <p class="eyebrow text-muted">Share</p>
                    <ul class="mt-4 flex flex-wrap gap-2 lg:flex-col lg:items-start">
                        <li><a class="tag hover:border-ink" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" data-no-transition>LinkedIn</a></li>
                        <li><a class="tag hover:border-ink" href="https://x.com/intent/post?url={{ urlencode($shareUrl) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener noreferrer" data-no-transition>X</a></li>
                        <li><a class="tag hover:border-ink" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" data-no-transition>Facebook</a></li>
                        <li><button type="button" class="tag hover:border-ink" @click="navigator.clipboard.writeText(@js($shareUrl)).then(() => { copied = true; setTimeout(() => copied = false, 2500) })"><span x-text="copied ? 'Link copied' : 'Copy link'">Copy link</span></button></li>
                    </ul>
                    <p class="sr-only" aria-live="polite" x-text="copied ? 'Link copied to clipboard' : ''"></p>
                </div>
            </aside>
            <div class="order-1 lg:order-2 lg:col-span-8 lg:col-start-5">
                @if ($article->type === 'commentary')
                    <p class="mb-10 rounded-xl border border-stone-mid bg-stone-light p-5 text-sm text-muted">
                        <strong class="text-ink">Industry commentary.</strong> This article discusses the sector in general terms. It is not a company announcement and does not describe RAVHOLD’s own transactions, clients or results.
                    </p>
                @endif
                <div class="prose-rh max-w-none">{!! $html !!}</div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="panel panel-surface section-y" aria-labelledby="related-title">
            <div class="container-site">
                <div class="flex items-end justify-between gap-6">
                    <h2 id="related-title" class="h2" data-reveal="split">Related insights</h2>
                    <x-ui.link :href="route('insights.index')" static>All insights</x-ui.link>
                </div>
                <div class="mt-12 grid gap-4 md:grid-cols-3" data-reveal="stagger">
                    @foreach ($related as $item)
                        <x-insights.card :article="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
