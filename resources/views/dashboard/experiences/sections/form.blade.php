<form action="{{ $action }}"
      method="POST"
      class="space-y-6 rounded-sm
             border border-[var(--dash-border)] bg-[var(--dash-panel)] p-6">

    @csrf

    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <x-dashboard.career-field
            name="company_name"
            :label="__('Company / Organization')"
            :value="$experience->company_name"
            :required="true"
        />

        <x-dashboard.career-field
            name="role"
            :label="__('Job Role')"
            :value="$experience->role"
            :required="true"
        />

    </div>

    <x-dashboard.career-field
        name="location"
        :label="__('Location')"
        :value="$experience->location"
    />

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <x-dashboard.career-field
            name="start_date"
            :label="__('Start Date')"
            type="date"
            :value="$experience->start_date?->format('Y-m-d')"
            :required="true"
        />

        <x-dashboard.career-field
            name="end_date"
            :label="__('End Date')"
            type="date"
            :value="$experience->end_date?->format('Y-m-d')"
        />

    </div>

    <input type="hidden"
           name="is_current"
           value="0">

    <label class="flex items-center gap-3">

        <input type="checkbox"
               name="is_current"
               value="1"
               @checked(old(
                   'is_current',
                   $experience->is_current
               ))
               class="h-5 w-5 accent-[#d9411e]">

        <span class="text-sm font-medium">

            {{ __('I currently work here') }}

        </span>

    </label>

    @error('is_current')

        <p class="text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

    <x-dashboard.career-field
        name="description"
        :label="__('Description')"
        type="textarea"
        :value="$experience->description"
    />

    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('dashboard.experiences.index') }}"
           class="text-sm font-medium text-slate-600">

            {{ __('Cancel') }}

        </a>

        <button type="submit"
                class="rounded-sm bg-[#d9411e]
                       px-6 py-3 text-sm font-semibold
                       text-white hover:bg-[#b83315]">

            {{ __('Save Experience') }}

        </button>

    </div>

</form>
