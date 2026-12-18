@props([
    'eyebrow' => null,
    'index' => null,
    'title',
    'intro' => null,
    'level' => 'h2',
    'align' => 'split', // split | stack
])
<div {{ $attributes->class(['grid gap-6 md:gap-10', 'lg:grid-cols-12 lg:items-end' => $align === 'split']) }}>
    <div @class(['lg:col-span-7' => $align === 'split'])>
        @if ($eyebrow)
            <x-ui.eyebrow :index="$index" class="mb-5" data-reveal="fade">{{ $eyebrow }}</x-ui.eyebrow>
        @endif
        <{{ $level }} class="h2" data-reveal="split">{{ $title }}</{{ $level }}>
    </div>
    @if ($intro)
        <p @class(['lead max-w-xl opacity-75', 'lg:col-span-5' => $align === 'split']) data-reveal="fade">{{ $intro }}</p>
    @endif
</div>
