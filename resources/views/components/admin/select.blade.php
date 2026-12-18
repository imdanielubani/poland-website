@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null])
@php $id = $attributes->get('id', $name); $err = $errors->first($name); $current = (string) old($name, $value); @endphp
<div>
    <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    <select {{ $attributes->merge(['class' => 'field', 'id' => $id, 'name' => $name]) }} @if ($err) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected($current === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
    @if ($err)<p id="{{ $id }}-error" class="field-error">{{ $err }}</p>@endif
</div>
