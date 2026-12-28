
@props([
    'name',
    'id' => null,
])

@error($name)

    <p data-ui="field-error" id="{{ $id ?? $name }}-error"
       {{ $attributes->class([
           'mt-1 text-xs font-medium text-red-600',
       ]) }}>

        {{ $message }}

    </p>

@enderror
