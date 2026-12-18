<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Insights" :title="$category ? $category->name : 'Insights and announcements.'"
                 :lead="$category?->description ?? 'Company announcements, clearly marked, alongside general commentary on the sectors in which RAVHOLD is registered to operate.'"
                 :breadcrumbs="$category ? [['label' => 'Insights', 'url' => route('insights.index')], ['label' => $category->name]] : [['label' => 'Insights']]" />

    <section class="container-site pb-[var(--section-y)]" aria-label="Articles">
        {{-- Filters --}}
        <div class="flex flex-col gap-6 border-b border-stone-mid pb-8 lg:flex-row lg:items-end lg:justify-between">
            <nav aria-label="Article categories">
                <ul class="flex flex-wrap gap-2">
                    <li><a href="{{ route('insights.index') }}" @class(['tag transition-colors', 'bg-ink text-stone-light border-ink' => ! $category && ! $type]) @if (! $category && ! $type) aria-current="page" @endif>All</a></li>
                    @foreach ($categories as $cat)
                        <li><a href="{{ route('insights.category', $cat) }}" @class(['tag transition-colors hover:border-ink', 'bg-ink text-stone-light border-ink' => $category?->is($cat)]) @if ($category?->is($cat)) aria-current="page" @endif>{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
                <ul class="mt-3 flex flex-wrap gap-4 text-sm" aria-label="Article type">
                    @foreach (\App\Models\Article::TYPES as $key => $label)
                        <li><a href="{{ request()->fullUrlWithQuery(['type' => $type === $key ? null : $key, 'page' => null]) }}" @class(['link-u-static', 'font-medium' => $type === $key]) @if ($type === $key) aria-current="true" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <form method="GET" action="{{ $category ? route('insights.category', $category) : route('insights.index') }}" role="search" class="flex w-full max-w-sm gap-2">
                <label for="insight-search" class="sr-only">Search insights</label>
                <input id="insight-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Search insights" class="field !rounded-full !py-3">
                @if ($type)<input type="hidden" name="type" value="{{ $type }}">@endif
                <button type="submit" class="btn btn-sm shrink-0" aria-label="Search"><x-ui.icon name="search" class="size-4" /></button>
            </form>
        </div>

        @if ($search !== '')
            <p class="mt-8 text-muted" role="status">{{ $articles->total() }} {{ Str::plural('result', $articles->total()) }} for “{{ $search }}”. <a class="link-u-static text-ink" href="{{ url()->current() }}">Clear search</a></p>
        @endif

        {{-- Featured --}}
        @if ($featured)
            <article class="mt-12 grid overflow-hidden rounded-[var(--radius-panel)] bg-surface md:grid-cols-2" data-reveal="fade">
                <div class="card-media aspect-[16/11] md:aspect-auto">
                    <x-media.picture :name="$featured->image ?: 'news-default'" alt="" sizes="(min-width: 768px) 50vw, 100vw" class="block h-full" />
                </div>
                <div class="flex flex-col p-8 md:p-12">
                    <p class="flex flex-wrap gap-x-3 font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-muted">
                        <span class="text-moss">Featured</span><span aria-hidden="true">·</span><span>{{ $featured->typeLabel() }}</span><span aria-hidden="true">·</span><span>{{ $featured->category_name }}</span>
                    </p>
                    <h2 class="h2 mt-6"><a href="{{ route('insights.show', $featured->slug) }}" class="after:absolute after:inset-0 hover:underline decoration-1 underline-offset-4">{{ $featured->title }}</a></h2>
                    <p class="mt-5 text-lg text-muted">{{ $featured->excerpt }}</p>
                    <p class="mt-auto flex gap-4 pt-8 text-sm text-muted">
                        <time datetime="{{ $featured->published_at->toDateString() }}">{{ $featured->published_at->format('j F Y') }}</time>
                        <span>{{ $featured->reading_minutes }} min read</span>
                    </p>
                </div>
            </article>
        @endif

        @if ($articles->isEmpty() && ! $featured)
            <div class="mt-16 rounded-[var(--radius-panel)] bg-surface p-10 text-center md:p-16">
                <h2 class="h3">No articles found</h2>
                <p class="mx-auto mt-3 max-w-md text-muted">{{ $search !== '' ? 'Try a different search term or browse all categories.' : 'New articles will appear here when published.' }}</p>
                <div class="mt-8"><x-ui.button :href="route('insights.index')" variant="outline">All insights</x-ui.button></div>
            </div>
        @else
            <div class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-3" data-reveal="stagger">
                @foreach ($articles as $article)
                    <x-insights.card :article="$article" />
                @endforeach
            </div>
            @if ($articles->hasPages())
                <div class="mt-14">{{ $articles->links('partials.pagination') }}</div>
            @endif
        @endif
    </section>
</x-layouts.site>
