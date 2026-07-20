@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $label = method_exists($status, 'label') ? $status->label() : $value;
    $classes = match ($value) {
        'available', 'active' => 'bg-emerald-100 text-emerald-800',
        'completed' => 'bg-stone-200 text-stone-800',
        'overdue', 'unavailable' => 'bg-red-100 text-red-800',
        default => 'bg-stone-100 text-stone-800',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-md px-2 py-1 text-xs font-medium {$classes}"]) }}>{{ $label }}</span>
