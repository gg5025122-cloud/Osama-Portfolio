
@props([
    'name',
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'rows' => 4,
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

    <textarea data-ui="field"
        name="{{ $name }}"
        id="{{ $id }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"

        @required($required)

        aria-invalid="{{ $hasError ? 'true' : 'false' }}"

        @if ($hasError)
            aria-describedby="{{ $id }}-error"
        @endif

        {{ $attributes->class([
            'w-full resize-y rounded-sm border bg-white',
            'px-4 py-3 text-sm leading-relaxed',
            'text-slate-900 outline-none transition',
            'placeholder:text-slate-400 focus:ring-4',
            'border-slate-200 focus:border-[#d9411e] focus:ring-[#d9411e]/15' => !$hasError,
            'border-rose-500 focus:border-rose-500 focus:ring-rose-500/15' => $hasError,
        ]) }}
    >{{ old($name, $value) }}</textarea>

   <x-forms.error :name="$name" :id="$id" />

</div>
