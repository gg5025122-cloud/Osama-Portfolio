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

            {{ __('Skill Name') }}

        </label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $skill->name) }}"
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

        <label for="icon"
               class="mb-2 block text-sm font-medium">

            {{ __('Icon') }}

        </label>

        <input type="text"
               id="icon"
               name="icon"
               value="{{ old('icon', $skill->icon) }}"
               placeholder="shield-check"
               class="w-full rounded-sm border
                      border-slate-200 px-4 py-3
                      outline-none focus:border-[#d9411e]">

        <p class="mt-1 text-xs text-slate-500">
            {{ __('Optional Lucide icon name.') }}
        </p>

        @error('icon')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label for="proficiency"
               class="mb-2 block text-sm font-medium">

            {{ __('Proficiency (%)') }}

        </label>

        <input type="number"
               id="proficiency"
               name="proficiency"
               min="0"
               max="100"
               step="1"
               value="{{ old('proficiency', $proficiency) }}"
               required
               class="w-full rounded-sm border
                      border-slate-200 px-4 py-3
                      outline-none focus:border-[#d9411e]">

        @error('proficiency')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('dashboard.skills.index') }}"
           class="text-sm font-medium text-slate-600">

            {{ __('Cancel') }}

        </a>

        <button type="submit"
                class="rounded-sm bg-[#d9411e]
                       px-6 py-3 text-sm font-semibold
                       text-white hover:bg-[#b83315]">

            {{ __('Save Skill') }}

        </button>

    </div>

</form>
