<section class="dashboard-panel space-y-5 p-6">

    <div class="flex items-center gap-3">

        <div class="flex h-10 w-10 items-center justify-center rounded-sm
                    border border-[var(--dash-accent-border)]
                    bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">
            <i data-lucide="upload" class="h-5 w-5" aria-hidden="true"></i>
        </div>

        <div>
            <h2 class="text-base font-bold text-[var(--dash-text)]">
                {{ __('Upload Images') }}
            </h2>
            <p class="text-xs text-[var(--dash-muted)]">
                {{ __('Up to 3 images per upload. Maximum 2 MB each.') }}
            </p>
        </div>

    </div>

    <form method="POST"
          action="{{ route('dashboard.projects.images.store', $project) }}"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf

        <label for="images" class="sr-only">
            {{ __('Select project images') }}
        </label>

        <input type="file"
               id="images"
               name="images[]"
               multiple
               required
               accept="image/jpeg,image/png,image/webp">

        @error('images')
            <p data-ui="field-error" class="text-xs font-medium text-[var(--dash-danger)]">
                {{ $message }}
            </p>
        @enderror

        @error('images.*')
            <p data-ui="field-error" class="text-xs font-medium text-[var(--dash-danger)]">
                {{ $message }}
            </p>
        @enderror

        <div class="flex justify-end">
            <x-ui.button type="submit" icon="upload">
                {{ __('Upload Images') }}
            </x-ui.button>
        </div>

    </form>

</section>
