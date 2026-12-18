<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Legal" :title="$title" :breadcrumbs="[['label' => 'Legal'], ['label' => $title]]" />

    <section class="container-site pb-[var(--section-y)]" aria-label="{{ $title }}">
        <div class="grid gap-12 lg:grid-cols-12">
            <nav class="lg:col-span-3" aria-label="Legal documents">
                <ul class="space-y-1 lg:sticky lg:top-28">
                    @foreach ($documents as $slug => $label)
                        <li>
                            <a href="{{ route('legal.show', $slug) }}" @class(['block rounded-full px-4 py-2.5 text-[0.9375rem] transition-colors', 'bg-ink text-stone-light' => $slug === $current, 'hover:bg-surface' => $slug !== $current]) @if ($slug === $current) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                    <li><button type="button" class="block w-full rounded-full px-4 py-2.5 text-left text-[0.9375rem] hover:bg-surface" x-data @click="$dispatch('consent:open')">Cookie preferences</button></li>
                </ul>
            </nav>
            <article class="prose-rh rounded-[var(--radius-panel)] bg-surface p-7 md:p-12 lg:col-span-8 lg:col-start-5 lg:max-w-none">
                {!! $html !!}
            </article>
        </div>
    </section>
</x-layouts.site>
