
@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => '',
    'placeholder' => 'Select an option',
    'required' => false,
    'id' => null,
])

@php
    $id = $id ?? $name;
    $selected = old($name, $value);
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

    <select data-ui="field"
        name="{{ $name }}"
        id="{{ $id }}"
        @required($required)
        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
        @if ($hasError)
            aria-describedby="{{ $id }}-error"
        @endif

        {{ $attributes->class([
            'w-full rounded-sm border bg-white px-4 py-3',
            'text-sm text-slate-900 outline-none transition focus:ring-4',
            'border-slate-200 focus:border-[#d9411e] focus:ring-[#d9411e]/15' => !$hasError,
            'border-rose-500 focus:ring-rose-500/15' => $hasError,
        ]) }}
    >

        <option value="" @selected((string) $selected === '')>
            {{ $placeholder }}
        </option>

        @foreach ($options as $key => $text)

            <option value="{{ $key }}"
                @selected((string) $selected === (string) $key)>

                {{ $text }}

            </option>

        @endforeach

    </select>

    <x-forms.error :name="$name" :id="$id" />

</div>
