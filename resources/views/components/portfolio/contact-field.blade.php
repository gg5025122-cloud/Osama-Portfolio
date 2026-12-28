@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
    'maxlength' => 255,
])

@php
    $id = 'contact-' . $name;
    $value = old($name);
    $value = is_string($value) ? $value : '';
@endphp

<div>

    <label for="{{ $id }}" class="editorial-index block">

        {{ $label }}

        @if ($required)
            <span class="text-[var(--accent)]">*</span>
        @endif

    </label>

    @if ($type === 'textarea')

        <textarea id="{{ $id }}"
                  name="{{ $name }}"
                  placeholder="{{ $placeholder }}"
                  maxlength="{{ $maxlength }}"
                  rows="4"
                  @required($required)
                  aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
                  @if ($errors->has($name))
                      aria-describedby="{{ $id }}-error"
                  @endif
                  class="input-ruled resize-y">{{ $value }}</textarea>

    @else

        <input type="{{ $type }}"
               id="{{ $id }}"
               name="{{ $name }}"
               value="{{ $value }}"
               placeholder="{{ $placeholder }}"
               maxlength="{{ $maxlength }}"
               @required($required)
               aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
               @if ($errors->has($name))
                   aria-describedby="{{ $id }}-error"
               @endif
               class="input-ruled">

    @endif

    @error($name)

        <p id="{{ $id }}-error" class="mt-2 font-mono text-xs text-rose-500">
            {{ $message }}
        </p>

    @enderror

</div>
