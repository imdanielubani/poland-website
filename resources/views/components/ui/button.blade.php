@props([
    'href' => null,
    'variant' => 'dark', // dark | lime | light | outline
    'type' => 'button',
    'icon' => 'arrow',
])
@php
    $classes = 'btn' . match ($variant) {
        'lime' => ' btn-lime',
        'light' => ' btn-light',
        'outline' => ' btn-outline',
        default => '',
    };
    $label = new \Illuminate\Support\HtmlString(trim((string) $slot));
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
@endif
        <span class="btn-label"><span>{{ $label }}</span><span aria-hidden="true">{{ $label }}</span></span>
        <span class="btn-chip" aria-hidden="true"><x-ui.icon :name="$icon" class="size-4" /></span>
@if ($href)
    </a>
@else
    </button>
@endif
