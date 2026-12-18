@props(['items' => []])
{{-- $items: list of ['label' => string, 'url' => ?string]. Last item is the current page. --}}
@if (count($items))
    <nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-sm']) }}>
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 font-mono text-[0.6875rem] uppercase tracking-[0.1em]">
            <li><a href="{{ route('home') }}" class="link-u opacity-70 hover:opacity-100">Home</a></li>
            @foreach ($items as $item)
                <li aria-hidden="true" class="opacity-40">/</li>
                <li>
                    @if (! $loop->last && ! empty($item['url']))
                        <a href="{{ $item['url'] }}" class="link-u opacity-70 hover:opacity-100">{{ $item['label'] }}</a>
                    @else
                        <span aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
    <script type="application/ld+json" @cspNonce>{!! \App\Support\StructuredData::encode(\App\Support\StructuredData::breadcrumbs($items, url()->current())) !!}</script>
@endif
