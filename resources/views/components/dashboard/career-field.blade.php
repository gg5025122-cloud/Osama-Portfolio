@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
])

<div class="space-y-2">

    <label for="{{ $name }}"
           class="block text-sm font-medium
                  text-[var(--dash-text)]">

        {{ $label }}

        @if ($required)
            <span class="text-rose-500">*</span>
        @endif

    </label>

    @if ($type === 'textarea')

        <textarea data-ui="field"
                  id="{{ $name }}"
                  name="{{ $name }}"
                  rows="5"
                  @required($required)
                  class="w-full resize-y rounded-xl border
                         border-[var(--dash-border)] px-4 py-3
                         text-sm leading-relaxed outline-none transition
                         focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">{{ old($name, $value) }}</textarea>

    @else

        <input data-ui="field"
               type="{{ $type }}"
               id="{{ $name }}"
               name="{{ $name }}"
               value="{{ old($name, $value) }}"
               @required($required)
               class="w-full rounded-xl border
                      border-[var(--dash-border)] px-4 py-3
                      text-sm outline-none transition
                      focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">

    @endif

    @error($name)

        <p data-ui="field-error" class="mt-1 text-xs font-medium text-rose-500">
            {{ $message }}
        </p>

    @enderror

</div>
