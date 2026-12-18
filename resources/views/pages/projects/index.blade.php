<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Projects" title="Selected projects."
                 lead="This portfolio presents projects in which RAVHOLD has been directly involved. Each entry is verified and approved before publication."
                 :breadcrumbs="[['label' => 'Projects']]" />

    <section class="container-site pb-[var(--section-y)]" aria-label="Project portfolio">
        @if ($categories->isNotEmpty())
            <nav class="border-b border-stone-mid pb-8" aria-label="Project categories">
                <ul class="flex flex-wrap gap-2">
                    <li><a href="{{ route('projects.index') }}" @class(['tag', 'bg-ink text-stone-light border-ink' => ! $category])>All</a></li>
                    @foreach ($categories as $cat)
                        <li><a href="{{ route('projects.index', ['category' => $cat->slug]) }}" @class(['tag hover:border-ink', 'bg-ink text-stone-light border-ink' => $category?->is($cat)])>{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($projects->isEmpty())
            <div class="grid gap-10 rounded-[var(--radius-panel)] bg-surface p-8 md:p-14 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <x-ui.eyebrow>Portfolio in preparation</x-ui.eyebrow>
                    <h2 class="h2 mt-6">Projects will be published once verified.</h2>
                    <p class="mt-6 max-w-xl text-lg text-muted">We publish only projects that can be documented and that the parties involved have approved for publication. No project is shown until that verification is complete.</p>
                </div>
                <div class="flex flex-col justify-end gap-3 lg:col-span-4 lg:col-start-9">
                    <x-ui.button :href="route('activities.index')">Business activities</x-ui.button>
                    <x-ui.button :href="route('investments')" variant="outline">Investments &amp; development</x-ui.button>
                </div>
            </div>
        @else
            <div class="mt-12 grid gap-4 md:grid-cols-2" data-reveal="stagger">
                @foreach ($projects as $project)
                    <a href="{{ route('projects.show', $project->slug) }}" class="card group flex flex-col">
                        <div class="card-media aspect-[16/10]">
                            @if ($project->cover)
                                <img src="{{ $project->cover->url() }}" alt="{{ $project->cover->alt_text }}" loading="lazy" class="h-full w-full object-cover" width="{{ $project->cover->width }}" height="{{ $project->cover->height }}">
                            @else
                                <x-media.picture :name="$project->activity?->image ?? 'business-development'" alt="" class="block h-full" />
                            @endif
                        </div>
                        <div class="p-7">
                            <p class="font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-muted">{{ $project->category?->name }}@if ($project->period) · {{ $project->period }}@endif</p>
                            <h2 class="mt-4 text-2xl tracking-tight">{{ $project->title }}</h2>
                            <p class="mt-3 text-muted">{{ $project->summary }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            @if ($projects->hasPages())<div class="mt-14">{{ $projects->links('partials.pagination') }}</div>@endif
        @endif
    </section>

    @include('partials.cta', ['title' => 'Discuss a project with RAVHOLD.', 'text' => 'Enquiries about potential projects and cooperation are reviewed by the management office.'])
</x-layouts.site>
