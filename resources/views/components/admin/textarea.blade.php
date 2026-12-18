@props(['name', 'label', 'value' => null, 'help' => null, 'rows' => 4])
@php $id = $attributes->get('id', $name); $err = $errors->first($name); @endphp
<div>
    <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    <textarea {{ $attributes->merge(['class' => 'field', 'id' => $id, 'name' => $name, 'rows' => $rows]) }}
              @if ($err) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif ($help) aria-describedby="{{ $id }}-help" @endif>{{ old($name, $value) }}</textarea>
    @if ($help)<p id="{{ $id }}-help" class="mt-1.5 text-xs text-muted">{{ $help }}</p>@endif
    @if ($err)<p id="{{ $id }}-error" class="field-error">{{ $err }}</p>@endif
</div>
