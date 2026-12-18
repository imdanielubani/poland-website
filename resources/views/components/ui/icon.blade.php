@props(['name' => 'arrow'])
{{-- Minimal stroke icon set (24px grid, 1.5 stroke). Decorative unless a label is supplied by the caller. --}}
<svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.5', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
    @switch($name)
        @case('arrow')<path d="M5 12h14M13 6l6 6-6 6"/>@break
        @case('arrow-up-right')<path d="M7 17 17 7M8 7h9v9"/>@break
        @case('arrow-left')<path d="M19 12H5M11 18l-6-6 6-6"/>@break
        @case('plus')<path d="M12 5v14M5 12h14"/>@break
        @case('minus')<path d="M5 12h14"/>@break
        @case('close')<path d="M6 6l12 12M18 6 6 18"/>@break
        @case('menu')<path d="M4 8h16M4 16h16"/>@break
        @case('search')<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>@break
        @case('check')<path d="m5 12.5 4.5 4.5L19 7.5"/>@break
        @case('download')<path d="M12 4v11m0 0-4.5-4.5M12 15l4.5-4.5M5 19.5h14"/>@break
        @case('link')<path d="M10 14a4 4 0 0 0 5.66 0l3-3a4 4 0 0 0-5.66-5.66l-1 1M14 10a4 4 0 0 0-5.66 0l-3 3a4 4 0 0 0 5.66 5.66l1-1"/>@break
        @case('linkedin')<path d="M7 10v7M7 7v.01M11 17v-4a2.5 2.5 0 0 1 5 0v4M11 10v7"/><rect x="3" y="3" width="18" height="18" rx="3"/>@break
        @case('x')<path d="M4 4l16 16M20 4 4 20"/>@break
        @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>@break
        @case('file')<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/>@break
    @endswitch
</svg>
