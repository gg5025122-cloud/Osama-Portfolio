<form action="{{ $action }}"
      method="POST"
      class="space-y-6 rounded-sm
             border border-[var(--dash-border)] bg-[var(--dash-panel)] p-6 shadow-sm">

    @csrf

    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>

        <label for="name"
               class="mb-2 block text-sm font-medium">

            {{ __('Technology Name') }}

        </label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $technology->name) }}"
               required
               class="w-full rounded-sm border
                      border-slate-200 px-4 py-3
                      outline-none focus:border-[#d9411e]">

        @error('name')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label for="slug"
               class="mb-2 block text-sm font-medium">

            {{ __('Slug') }}

        </label>

        <input type="text"
               id="slug"
               name="slug"
               value="{{ old('slug', $technology->slug) }}"
               class="w-full rounded-sm border
                      border-slate-200 px-4 py-3
                      outline-none focus:border-[#d9411e]">

        <p class="mt-1 text-xs text-slate-500">
            {{ __('Leave empty to generate automatically.') }}
        </p>

        @error('slug')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label for="color"
               class="mb-2 block text-sm font-medium">

            {{ __('Technology Color') }}

        </label>

        <input type="text"
               id="color"
               name="color"
               value="{{ old('color', $technology->color) }}"
               placeholder="#FF2D20"
               class="w-full rounded-sm border
                      border-slate-200 px-4 py-3
                      outline-none focus:border-[#d9411e]">

        <p class="mt-1 text-xs text-slate-500">
            {{ __('Optional hexadecimal color.') }}
        </p>

        @error('color')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('dashboard.technologies.index') }}"
           class="text-sm font-medium text-slate-600">

            {{ __('Cancel') }}

        </a>

        <button type="submit"
                class="rounded-sm bg-[#d9411e]
                       px-6 py-3 text-sm font-semibold
                       text-white hover:bg-[#b83315]">

            {{ __('Save Technology') }}

        </button>

    </div>

</form>
