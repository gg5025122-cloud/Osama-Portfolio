<form action="{{ $action }}"
      method="POST"
      class="space-y-6 rounded-sm
             border border-[var(--dash-border)] bg-[var(--dash-panel)] p-6">

    @csrf

    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <x-dashboard.career-field
        name="institution"
        :label="__('University / Institution')"
        :value="$education->institution"
        :required="true"
    />

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <x-dashboard.career-field
            name="degree"
            :label="__('Degree')"
            :value="$education->degree"
            :required="true"
        />

        <x-dashboard.career-field
            name="field_of_study"
            :label="__('Field of Study')"
            :value="$education->field_of_study"
            :required="true"
        />

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <x-dashboard.career-field
            name="start_date"
            :label="__('Start Date')"
            type="date"
            :value="$education->start_date?->format('Y-m-d')"
            :required="true"
        />

        <x-dashboard.career-field
            name="end_date"
            :label="__('End Date')"
            type="date"
            :value="$education->end_date?->format('Y-m-d')"
        />

    </div>

    <p class="text-xs text-slate-500">
        {{ __('Leave End Date empty if you are still studying.') }}
    </p>

    <x-dashboard.career-field
        name="grade"
        :label="__('Grade / GPA')"
        :value="$education->grade"
    />

    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('dashboard.educations.index') }}"
           class="text-sm font-medium text-slate-600">

            {{ __('Cancel') }}

        </a>

        <button type="submit"
                class="rounded-sm bg-[#d9411e]
                       px-6 py-3 text-sm font-semibold
                       text-white hover:bg-[#b83315]">

            {{ __('Save Education') }}

        </button>

    </div>

</form>
