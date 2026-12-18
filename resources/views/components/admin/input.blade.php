@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null])
@php $id = $attributes->get('id', str_replace(['[', ']'], ['-', ''], $name)); $err = $errors->first($name); @endphp
<div>
    <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    <input {{ $attributes->merge(['class' => 'field', 'id' => $id, 'name' => $name, 'type' => $type, 'value' => old($name, $value)]) }}
           @if ($err) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif ($help) aria-describedby="{{ $id }}-help" @endif>
    @if ($help)<p id="{{ $id }}-help" class="mt-1.5 text-xs text-muted">{{ $help }}</p>@endif
    @if ($err)<p id="{{ $id }}-error" class="field-error">{{ $err }}</p>@endif
</div>
