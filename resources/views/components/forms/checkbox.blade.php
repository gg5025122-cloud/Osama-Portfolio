
@props([
    'name',
    'label',
    'checked' => false,
    'id' => null,
])

@php
    $id = $id ?? $name;
@endphp

<div class="space-y-2">

    <label for="{{ $id }}"
           class="flex cursor-pointer items-center gap-3">

        <input type="hidden" name="{{ $name }}" value="0">

        <input
            data-ui="checkbox" type="checkbox"
            name="{{ $name }}"
            id="{{ $id }}"
            value="1"
            @checked((string) old($name, $checked ? '1' : '0') === '1')

            {{ $attributes->class([
                'h-5 w-5 rounded-md border-slate-300',
                'accent-[#d9411e] focus:ring-teal-500',
            ]) }}
        >

        <span class="text-sm font-medium text-slate-700">

            {{ $label }}

        </span>

    </label>

    <x-forms.error :name="$name" :id="$id" />

</div>
