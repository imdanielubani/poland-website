<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Project" :title="$project->title" :lead="$project->summary"
                 :breadcrumbs="[['label' => 'Projects', 'url' => route('projects.index')], ['label' => $project->title]]"
                 :tags="array_filter([$project->category?->name, $project->activity?->name, $project->period])" />

    <section class="container-site pb-[var(--section-y)]" aria-label="Project details">
        <div class="prose-rh mx-auto max-w-3xl">{!! $html !!}</div>
        @if ($project->images->isNotEmpty())
            <div class="mt-16 grid gap-4 md:grid-cols-2">
                @foreach ($project->images as $image)
                    <figure class="overflow-hidden rounded-[var(--radius-card)]" data-reveal="mask">
                        <img src="{{ $image->media->url() }}" alt="{{ $image->media->alt_text }}" loading="lazy" class="w-full object-cover" width="{{ $image->media->width }}" height="{{ $image->media->height }}">
                        @if ($image->caption)<figcaption class="mt-3 text-sm text-muted">{{ $image->caption }}</figcaption>@endif
                    </figure>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.site>
