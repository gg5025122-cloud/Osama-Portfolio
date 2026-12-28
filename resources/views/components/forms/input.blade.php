
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'icon' => null,
    'id' => null,
    'required' => false,
])

@php
    $id = $id ?? $name;
    $hasError = $errors->has($name);
@endphp

<div class="space-y-2">

    @if ($label)
        <label for="{{ $id }}"
               class="block text-sm font-medium text-slate-700">

            {{ $label }}

            @if ($required)
                <span class="text-red-500">*</span>
            @endif

        </label>
    @endif

    <div class="relative">

        @if ($icon)
            <i data-lucide="{{ $icon }}"
               class="pointer-events-none absolute start-4
                      top-1/2 h-5 w-5 -translate-y-1/2
                      text-slate-400"
               aria-hidden="true"></i>
        @endif

        <input data-ui="field"
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $id }}"
            placeholder="{{ $placeholder }}"

            @unless(in_array($type, ['password', 'file'], true))
                value="{{ old($name, $value) }}"
            @endunless

            @required($required)

            aria-invalid="{{ $hasError ? 'true' : 'false' }}"

            @if ($hasError)
                aria-describedby="{{ $id }}-error"
            @endif

            {{ $attributes->class([
                'w-full rounded-sm border bg-white py-3 pe-4',
                'text-sm text-slate-900 outline-none transition',
                'placeholder:text-slate-400 focus:ring-4',
                'ps-12' => $icon,
                'ps-4' => !$icon,
                'border-slate-200 focus:border-[#d9411e] focus:ring-[#d9411e]/15' => !$hasError,
                'border-rose-500 focus:border-rose-500 focus:ring-rose-500/15' => $hasError,
            ]) }}
        >

    </div>

   <x-forms.error :name="$name" :id="$id" />

</div>
