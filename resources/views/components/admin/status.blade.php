@props(['value', 'label' => null])
@php
    $class = match ($value) {
        'new', 'received', 'draft' => 'badge-lime',
        'in_progress', 'reviewing', 'scheduled', 'shortlisted' => 'badge-sand',
        'published', 'closed', 'active' => 'badge-moss',
        'spam', 'declined', 'inactive', 'withdrawn' => 'badge-error',
        default => '',
    };
@endphp
<span {{ $attributes->merge(['class' => "badge {$class}"]) }}>{{ $label ?? ucfirst(str_replace('_', ' ', (string) $value)) }}</span>
