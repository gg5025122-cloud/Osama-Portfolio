
@props([
    'type' => 'info',
    'title' => null,
])

@php
    $variants = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'danger' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-blue-200 bg-blue-50 text-blue-800',
    ];

    $icons = [
        'success' => 'circle-check',
        'danger' => 'circle-alert',
        'warning' => 'triangle-alert',
        'info' => 'info',
    ];
@endphp

<div data-ui="alert" data-variant="{{ $type }}"
    role="{{ in_array($type, ['danger', 'warning']) ? 'alert' : 'status' }}"

    {{ $attributes->class([
        'flex items-start gap-3 rounded-xl border p-4',
        $variants[$type] ?? $variants['info'],
    ]) }}
>

    <i data-lucide="{{ $icons[$type] ?? $icons['info'] }}"
       class="mt-0.5 h-5 w-5 shrink-0"
       aria-hidden="true"></i>

    <div>

        @if ($title)

            <p class="font-semibold">{{ $title }}</p>

        @endif

        <div class="text-sm">

            {{ $slot }}

        </div>

    </div>

</div>
