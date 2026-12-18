@props(['article'])
{{-- Article teaser card. $article: model or array with slug, title, excerpt, category, published_at, reading_minutes, image. --}}
<a href="{{ route('insights.show', $article['slug']) }}" class="card group flex flex-col">
    <div class="card-media aspect-[16/10]">
        <x-media.picture :name="$article['image'] ?: 'news-default'" alt="" sizes="(min-width: 768px) 33vw, 100vw" class="block h-full" />
    </div>
    <div class="flex flex-1 flex-col p-7">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-muted">
            <span>{{ $article['category_name'] ?? 'Insight' }}</span>
            <span aria-hidden="true">·</span>
            <span>{{ $article['reading_minutes'] }} min read</span>
        </p>
        <h3 class="mt-4 text-xl leading-snug tracking-tight">{{ $article['title'] }}</h3>
        <p class="mt-3 line-clamp-3 text-[0.9375rem] text-muted">{{ $article['excerpt'] }}</p>
        <time class="mt-auto pt-6 text-sm text-muted" datetime="{{ \Illuminate\Support\Carbon::parse($article['published_at'])->toDateString() }}">{{ \Illuminate\Support\Carbon::parse($article['published_at'])->format('j F Y') }}</time>
    </div>
</a>
