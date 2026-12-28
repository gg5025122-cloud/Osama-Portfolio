@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'disabled' => false,
])

@php
    $variants = [
        'primary' => 'bg-[#d9411e] text-white hover:bg-[#b83315]',
        'secondary' => 'bg-stone-800 text-white hover:bg-stone-900',
        'success' => 'bg-emerald-700 text-white hover:bg-emerald-800',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
        'outline' => 'border border-stone-300 bg-transparent text-stone-800 hover:bg-stone-100',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2.5 text-xs',
        'lg' => 'px-6 py-3.5 text-sm',
    ];
@endphp

<button data-ui="button" data-variant="{{ $variant }}"
    type="{{ $type }}"
    @disabled($disabled)

    {{ $attributes->class([
        'inline-flex cursor-pointer items-center justify-center gap-2',
        'rounded-sm font-mono font-bold uppercase tracking-wider transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2',
        'focus-visible:outline-[#d9411e]',
        'disabled:cursor-not-allowed disabled:opacity-50',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ]) }}
>

    @if ($icon)
        <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
    @endif

    {{ $slot }}

</button>
