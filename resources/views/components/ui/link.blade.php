@props(['href', 'static' => false])
<a href="{{ $href }}" {{ $attributes->class(['link-u', 'link-u-static' => $static]) }}>{{ $slot }}</a>
