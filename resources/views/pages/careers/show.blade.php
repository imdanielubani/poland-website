<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Vacancy" :title="$vacancy->title" :lead="$vacancy->summary"
                 :breadcrumbs="[['label' => 'Careers', 'url' => route('careers.index')], ['label' => $vacancy->title]]"
                 :tags="array_filter([$vacancy->categoryLabel(), $vacancy->employment_type ? ucfirst(str_replace('-', ' ', $vacancy->employment_type)) : null, $vacancy->work_mode ? ucfirst(str_replace('-', ' ', $vacancy->work_mode)) : null, $vacancy->closes_on ? 'Apply by '.$vacancy->closes_on->format('j F Y') : null])" />
    <section class="container-site pb-[var(--section-y)]">
        <div class="prose-rh mx-auto max-w-3xl">{!! $html !!}</div>
    </section>
    <section id="apply" class="panel panel-surface section-y scroll-mt-24" aria-labelledby="apply-title">
        <div class="container-site mx-auto max-w-3xl">
            <h2 id="apply-title" class="h2">Apply for this role</h2>
            <div class="mt-10">@include('pages.careers._form', ['vacancy' => $vacancy])</div>
        </div>
    </section>
</x-layouts.site>
