<section class="dashboard-panel space-y-6 p-6">

    <div>
        <h2 class="text-lg font-semibold text-[var(--dash-text)]">
            {{ __('Change Password') }}
        </h2>

        <p class="mt-1 text-sm text-[var(--dash-muted)]">
            {{ __('Use a strong password and log out from other devices after changing it.') }}
        </p>
    </div>

    <form action="{{ route('dashboard.profile.password.update') }}"
          method="POST"
          class="grid grid-cols-1 gap-5 md:grid-cols-2">

        @csrf
        @method('PUT')

        <div class="md:col-span-2">
            <label for="current_password"
                   class="mb-2 block text-sm font-medium text-[var(--dash-text)]">
                {{ __('Current Password') }}
            </label>

            <input data-ui="field"
                   type="password"
                   id="current_password"
                   name="current_password"
                   autocomplete="current-password"
                   required
                   class="w-full rounded-sm border border-[var(--dash-border)]
                          px-4 py-3 text-sm outline-none
                          focus:border-emerald-500
                          focus:ring-4 focus:ring-emerald-500/10">

            @error('current_password')
                <p class="mt-1 text-sm text-[var(--dash-danger)]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        @foreach ([
            'password' => 'New Password',
            'password_confirmation' => 'Confirm New Password',
        ] as $field => $label)

            <div>
                <label for="{{ $field }}"
                       class="mb-2 block text-sm font-medium text-[var(--dash-text)]">
                    {{ __($label) }}
                </label>

                <input data-ui="field"
                       type="password"
                       id="{{ $field }}"
                       name="{{ $field }}"
                       autocomplete="new-password"
                       required
                       class="w-full rounded-sm border border-[var(--dash-border)]
                              px-4 py-3 text-sm outline-none
                              focus:border-emerald-500
                              focus:ring-4 focus:ring-emerald-500/10">

                @error($field)
                    <p class="mt-1 text-sm text-[var(--dash-danger)]">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        @endforeach

        <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-[var(--dash-muted)]">
                {{ __('At least 12 characters: uppercase, lowercase, number and symbol.') }}
            </p>

            <button type="submit"
                    class="rounded-sm bg-[#d9411e] px-6 py-3
                           text-sm font-semibold text-white
                           transition-colors hover:bg-[#b83315]">
                {{ __('Change Password') }}
            </button>
        </div>

    </form>

</section>
