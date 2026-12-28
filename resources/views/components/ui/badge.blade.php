
@props([
    'variant' => 'default',
])

@php
    $variants = [
        'default' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-emerald-100 text-emerald-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-blue-100 text-blue-800',
        'primary' => 'bg-indigo-100 text-indigo-800',
    ];
@endphp

<span data-ui="badge" data-variant="{{ $variant }}" {{ $attributes->class([
    'inline-flex items-center rounded-full',
    'px-3 py-1 text-xs font-semibold',
    $variants[$variant] ?? $variants['default'],
]) }}>

    {{ $slot }}

</span>
