<section class="dashboard-panel space-y-6 p-6">

    <div class="space-y-4">

        <h2 class="text-lg font-semibold text-[var(--dash-text)]">
            {{ __('Profile Photo') }}
        </h2>

        @if ($profile->avatar)

            <img src="{{ asset('storage/' . $profile->avatar) }}"
                 alt="{{ __('Profile Photo') }}"
                 class="mx-auto h-28 w-28
                        rounded-full object-cover">

        @else

            <div class="mx-auto flex h-28 w-28
                        items-center justify-center
                        rounded-full bg-[var(--dash-accent-soft)]
                        text-3xl font-bold text-[var(--dash-accent)]">

                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}

            </div>

        @endif

        <input type="file"
               id="avatar"
               name="avatar"
               aria-label="{{ __('Profile Photo') }}"
               accept="image/jpeg,image/png,image/webp"
               class="w-full text-sm text-[var(--dash-muted)]
                      file:me-3 file:rounded-sm
                      file:border-0 file:bg-[var(--dash-accent-soft)]
                      file:px-4 file:py-2
                      file:text-[var(--dash-accent)]">

        <p class="text-xs text-[var(--dash-muted)]">
            {{ __('JPG, PNG or WEBP. Maximum 2 MB.') }}
        </p>

        @error('avatar')

            <p class="text-sm text-[var(--dash-danger)]">
                {{ $message }}
            </p>

        @enderror

    </div>

    <div class="space-y-4 border-t border-[var(--dash-border)] pt-6">

        <h2 class="text-lg font-semibold text-[var(--dash-text)]">
            {{ __('Resume / CV') }}
        </h2>

        @if ($profile->cv_file)

            <a href="{{ asset('storage/' . $profile->cv_file) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="block text-sm font-medium
                      text-[var(--dash-accent)] hover:underline">

                {{ __('View current CV') }}

            </a>

        @endif

        <input type="file"
               id="cv_file"
               name="cv_file"
               aria-label="{{ __('Upload CV') }}"
               accept="application/pdf"
               class="w-full text-sm text-[var(--dash-muted)]
                      file:me-3 file:rounded-sm
                      file:border-0 file:bg-[var(--dash-accent-soft)]
                      file:px-4 file:py-2
                      file:text-[var(--dash-accent)]">

        <p class="text-xs text-[var(--dash-muted)]">
            {{ __('PDF document. Maximum 5 MB.') }}
        </p>

        @error('cv_file')

            <p class="text-sm text-[var(--dash-danger)]">
                {{ $message }}
            </p>

        @enderror

    </div>

</section>
