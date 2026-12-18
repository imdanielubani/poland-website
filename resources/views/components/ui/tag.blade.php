@props(['variant' => 'line'])
<span {{ $attributes->class(['tag', 'tag-lime' => $variant === 'lime']) }}>{{ $slot }}</span>
