{{-- Reusable enquiry call to action. Params: $title, $text, optional $area (activity slug to preselect). --}}
<section class="panel panel-sand section-y" aria-labelledby="cta-{{ $ctaId = 'c'.substr(md5($title), 0, 6) }}">
    <div class="container-site grid gap-10 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-8">
            <x-ui.eyebrow data-reveal="fade">Business enquiries</x-ui.eyebrow>
            <h2 id="cta-{{ $ctaId }}" class="h1 mt-6" data-reveal="split">{{ $title }}</h2>
            <p class="lead mt-6 max-w-2xl text-ink/70" data-reveal="fade">{{ $text }}</p>
        </div>
        <div class="lg:col-span-4 lg:text-right" data-reveal="fade">
            <x-ui.button :href="route('contact', isset($area) ? ['area' => $area] : [])">Make an enquiry</x-ui.button>
        </div>
    </div>
</section>
