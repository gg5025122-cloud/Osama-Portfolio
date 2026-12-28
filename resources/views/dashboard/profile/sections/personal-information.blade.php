<section class="dashboard-panel space-y-6 p-6">

    <h2 class="text-lg font-semibold text-[var(--dash-text)]">
        {{ __('Personal Information') }}
    </h2>

    @foreach ([
        'name' => ['Full Name', $user->name],
        'job_title' => ['Job Title', $profile->job_title],
        'phone' => ['Phone Number', $profile->phone],
        'location' => ['Location', $profile->location],
    ] as $field => [$label, $value])

        <div>

            <label for="{{ $field }}"
                   class="mb-2 block text-sm
                          font-medium text-[var(--dash-text)]">

                {{ __($label) }}

            </label>

            <input data-ui="field" type="{{ $field === 'phone' ? 'tel' : 'text' }}"
                   id="{{ $field }}"
                   name="{{ $field }}"
                   value="{{ old($field, $value) }}"
                   @required(in_array($field, ['name', 'job_title']))
                   class="w-full rounded-sm border
                          border-[var(--dash-border)] px-4 py-3
                          text-sm outline-none
                          focus:border-emerald-500
                          focus:ring-4 focus:ring-emerald-500/10">

            @error($field)

                <p class="mt-1 text-sm text-[var(--dash-danger)]">
                    {{ $message }}
                </p>

            @enderror

        </div>

    @endforeach

    <div>

        <label for="bio"
               class="mb-2 block text-sm
                      font-medium text-[var(--dash-text)]">

            {{ __('Biography') }}

        </label>

        <textarea data-ui="field" id="bio"
                  name="bio"
                  rows="5"
                  class="w-full rounded-sm border
                         border-[var(--dash-border)] p-4
                         text-sm outline-none
                         focus:border-emerald-500">{{ old('bio', $profile->bio) }}</textarea>

        @error('bio')

            <p class="mt-1 text-sm text-[var(--dash-danger)]">
                {{ $message }}
            </p>

        @enderror

    </div>

    <div>

        <input type="hidden"
               name="is_available_for_hire"
               value="0">

        <label class="flex cursor-pointer
                      items-center gap-3">

            <input type="checkbox"
                   name="is_available_for_hire"
                   value="1"
                   @checked(old(
                       'is_available_for_hire',
                       $profile->is_available_for_hire
                   ))
                   class="h-5 w-5 accent-emerald-600">

            <span class="text-sm font-medium text-[var(--dash-text)]">

                {{ __('Available for hire') }}

            </span>

        </label>

        @error('is_available_for_hire')

            <p class="mt-1 text-sm text-[var(--dash-danger)]">
                {{ $message }}
            </p>

        @enderror

    </div>

</section>
