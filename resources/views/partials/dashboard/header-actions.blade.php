<div class="flex items-center gap-2">

    <div>
        <label for="dashboard-theme-select" class="sr-only">
            {{ __('Color Theme') }}
        </label>

        <select
            id="dashboard-theme-select"
            data-theme-control
            title="{{ __('Color Theme') }}"
            class="dash-theme-control max-w-24 sm:max-w-none"
        >
            <option value="light">{{ __('Light') }}</option>
            <option value="dark" selected>{{ __('Dark') }}</option>
            <option value="system">{{ __('System') }}</option>
        </select>
    </div>

    @include('partials.shared.language-switcher')

    @if (\Illuminate\Support\Facades\Route::has('dashboard.messages.index'))
        <a href="{{ route('dashboard.messages.index') }}"
           title="{{ __('Messages') }}"
           aria-label="{{ __('Messages') }}"
           class="flex h-8 w-8 items-center justify-center border border-[var(--dash-border)]
                  text-[var(--dash-muted)] transition
                  hover:border-[var(--dash-accent)] hover:text-[var(--dash-accent)]">
            <i data-lucide="bell" class="h-4 w-4" aria-hidden="true"></i>
        </a>
    @endif

</div>
