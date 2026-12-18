<x-layouts.site :seo="$seo" header="dark">
    <x-page.hero eyebrow="Business activities" title="A diversified portfolio of registered business areas." image="corporate-strategy"
                 lead="RAVHOLD is registered for ten activity codes under the Polish Classification of Activities (PKD 2025), organised here into nine business areas."
                 :breadcrumbs="[['label' => 'Business Activities']]" />

    <section class="container-site section-y" aria-labelledby="areas-title">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <x-ui.eyebrow index="01" data-reveal="fade">Areas of activity</x-ui.eyebrow>
                <h2 id="areas-title" class="h2 mt-6" data-reveal="split">From fuel wholesale to professional services — governed as one company.</h2>
            </div>
            <p class="text-lg text-muted lg:col-span-4 lg:col-start-9" data-reveal="fade">Each area is described with the activity codes that define it. Registration sets out what the company may undertake; individual engagements and their terms are agreed case by case.</p>
        </div>

        <div class="mt-14 grid gap-3 md:grid-cols-2 lg:grid-cols-3" data-reveal="stagger">
            @foreach ($activities as $i => $a)
                <a href="{{ route('activities.show', $a['slug']) }}" @class(['card group flex flex-col', 'lg:col-span-2 lg:flex-row' => $i === 0])>
                    <div @class(['card-media aspect-[16/10]', 'lg:aspect-auto lg:w-1/2' => $i === 0])>
                        <x-media.picture :name="$a['image']" alt="" :sizes="$i === 0 ? '(min-width: 1024px) 33vw, 100vw' : '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw'" class="block h-full" />
                    </div>
                    <div class="flex flex-1 flex-col p-7 md:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <span class="font-mono text-xs text-muted">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            @if (($a['status'] ?? null) === 'principal')<x-ui.tag variant="lime">Principal activity</x-ui.tag>@endif
                        </div>
                        <h3 @class(['mt-8 tracking-tight', 'h2' => $i === 0, 'text-2xl' => $i !== 0])>{{ $a['name'] }}</h3>
                        <p class="mt-3 text-muted">{{ $a['short'] }}</p>
                        <div class="mt-auto flex items-center justify-between pt-8">
                            <span class="font-mono text-[0.6875rem] tracking-[0.08em] text-muted">PKD {{ implode(' · ', $a['pkd']) }}</span>
                            <span class="grid size-10 place-items-center rounded-full bg-stone transition-colors duration-300 group-hover:bg-lime"><x-ui.icon name="arrow-up-right" class="size-4" /></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="panel panel-ink section-y" aria-labelledby="registration-note-title">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-ui.eyebrow class="text-lime" index="02" data-reveal="fade">Registration and scope</x-ui.eyebrow>
                <h2 id="registration-note-title" class="h2 mt-6" data-reveal="split">What a registered activity means.</h2>
            </div>
            <div class="space-y-5 text-lg text-stone-light/75 lg:col-span-6 lg:col-start-7" data-reveal="fade">
                <p>In Poland, a company's activities are classified using PKD codes entered in the National Court Register. RAVHOLD's registered codes define the business areas in which the company may operate.</p>
                <p>Certain activities — for example fuel trading, regulated financial services and employment agency services — additionally require permits, concessions or entries in specialised registers. RAVHOLD undertakes such activities only where the required authorisations are in place.</p>
                <x-ui.link :href="route('about').'#registration'" static class="!text-lime">See the full registry details</x-ui.link>
            </div>
        </div>
    </section>

    @include('partials.cta', ['title' => 'Discuss a matter in one of our business areas.', 'text' => 'Select the relevant business area in the enquiry form and describe your request. The management office will direct it to the right person.'])
</x-layouts.site>
