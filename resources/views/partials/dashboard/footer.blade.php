<footer class="border-t border-[var(--dash-border)] bg-[var(--dash-panel)]/70
               px-4 py-4 md:px-6 lg:px-7">

    <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">

        {{-- Copyright --}}
        <p class="text-xs text-[var(--dash-muted)] sm:text-sm">

            &copy; {{ date('Y') }}

            <span class="font-semibold text-[var(--dash-text)]">
                {{ __('Osama Mohammed Naji Sharyan') }}.
            </span>

            {{ __('All rights reserved.') }}

        </p>

        {{-- System Information --}}
        <div class="flex items-center gap-3 text-xs font-medium text-[var(--dash-muted)]">

            <span>{{ __('Portfolio Management') }}</span>

            <span class="h-1 w-1 rounded-full bg-[#f05a36]"></span>

            <span class="rounded-full bg-[var(--dash-accent-soft)] px-2.5 py-0.5 text-[var(--dash-accent)]">
                {{ __('Version :number', ['number' => '1.0']) }}
            </span>

        </div>

    </div>

</footer>
