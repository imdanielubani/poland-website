@props([
    'name',              // image slug, e.g. "hero-architecture"
    'alt' => null,       // defaults to the register's alt text; pass "" for decorative images
    'sizes' => '100vw',
    'eager' => false,
    'class' => '',
    'imgClass' => 'h-full w-full object-cover',
])
@php
    $alt ??= \App\Support\ImageRegister::alt($name);
    $m = \App\Support\ImageRegister::manifest($name);
    $set = fn (string $ext, array $widths): string => collect($widths)->map(fn (int $w) => asset("images/{$name}-{$w}.{$ext}")." {$w}w")->implode(', ');
    $modern = $m['modern'] ?? [640, 1280, 1920];
    $fallback = $m['fallback'] ?? [1280, 1920];
    $w = 1920;
    $h = isset($m['ratio']) ? (int) round($w / $m['ratio']) : 1280;
@endphp
<picture {{ $attributes->merge(['class' => $class]) }} @if (! empty($m['lqip'])) style="background: center / cover no-repeat url('{{ $m['lqip'] }}')" @endif>
    <source type="image/avif" srcset="{{ $set('avif', $modern) }}" sizes="{{ $sizes }}">
    <source type="image/webp" srcset="{{ $set('webp', $modern) }}" sizes="{{ $sizes }}">
    <img src="{{ asset("images/{$name}-1280.jpg") }}"
         srcset="{{ $set('jpg', $fallback) }}"
         sizes="{{ $sizes }}"
         alt="{{ $alt }}"
         width="{{ $w }}" height="{{ $h }}"
         class="{{ $imgClass }}"
         @if ($eager) fetchpriority="high" loading="eager" @else loading="lazy" @endif
         decoding="async">
</picture>
