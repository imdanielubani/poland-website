@props([
    'name',              // image slug, e.g. "hero-architecture"
    'alt' => null,       // defaults to the register's alt text
    'sizes' => '100vw',
    'eager' => false,
    'class' => '',
    'imgClass' => 'h-full w-full object-cover',
])
@php
    $alt ??= \App\Support\ImageRegister::alt($name);
    $src = fn (int $w): string => asset("images/{$name}-{$w}.jpg");
@endphp
<picture {{ $attributes->merge(['class' => $class]) }}>
    <img src="{{ $src(1920) }}"
         srcset="{{ $src(960) }} 960w, {{ $src(1920) }} 1920w"
         sizes="{{ $sizes }}"
         alt="{{ $alt }}"
         width="1920" height="1280"
         class="{{ $imgClass }}"
         @if ($eager) fetchpriority="high" loading="eager" @else loading="lazy" @endif
         decoding="async">
</picture>
