@props(['index' => null, 'as' => 'p'])
<{{ $as }} {{ $attributes->merge(['class' => 'eyebrow']) }} @if ($index) data-index="{{ $index }}" @endif>{{ $slot }}</{{ $as }}>
