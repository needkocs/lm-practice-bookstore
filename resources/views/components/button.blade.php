@props(['variant' => 'primary'])

@php
    $classes = $variant === 'secondary'
        ? 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'
        : 'bg-emerald-700 text-white hover:bg-emerald-800';
@endphp

<button {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-emerald-600 {$classes}"]) }}>
    {{ $slot }}
</button>
