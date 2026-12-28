@php
    $mobile = $mobile ?? false;
@endphp

<aside @class([
    'dashboard-sidebar flex-col text-[var(--dash-text)]',
    'flex h-full w-full' => $mobile,
    'sticky top-0 hidden h-dvh w-60 shrink-0 lg:flex' => !$mobile,
])>

    {{-- Brand Masthead --}}
    <div class="flex h-16 shrink-0 items-center justify-between
                border-b border-[var(--dash-border)] px-5">

        <a href="{{ route('dashboard.index') }}"
           class="group flex min-w-0 items-center gap-2.5">

            <span class="h-3 w-3 shrink-0 bg-[var(--dash-accent)]
                         transition-transform duration-150 group-hover:rotate-45"
                  aria-hidden="true"></span>

            <div class="min-w-0">
                <p class="font-display truncate text-sm font-bold tracking-[0.08em] text-[var(--dash-text)]">
                    {{ app()->getLocale() === 'ar' ? 'أسامة شريان' : 'OSAMA SHARYAN' }}
                </p>
                <p class="truncate font-mono text-[9px] uppercase tracking-widest text-[var(--dash-muted)]">
                    Workspace / 01
                </p>
            </div>

        </a>

        @if ($mobile)
            <button type="button"
                    data-sidebar-close
                    aria-label="{{ __('Close navigation') }}"
                    class="cursor-pointer p-1.5 text-[var(--dash-muted)]
                           transition hover:text-[var(--dash-accent)]">
                <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
            </button>
        @endif

    </div>

    {{-- Navigation --}}
    @include('partials.dashboard.navigation')

    {{-- Sidebar Footer --}}
    <div class="shrink-0 border-t border-[var(--dash-border)] p-4">

        <a href="{{ route('portfolio.index') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="flex items-center justify-between border border-[var(--dash-border-strong)]
                  px-3.5 py-2.5 font-mono text-[11px] font-semibold uppercase tracking-wider
                  text-[var(--dash-text)] transition
                  hover:border-[var(--dash-accent)] hover:bg-[var(--dash-accent)] hover:text-white">

            <span class="inline-flex items-center gap-2">
                <i data-lucide="globe" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                <span>{{ __('View Portfolio') }}</span>
            </span>

            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 rtl:-scale-x-100" aria-hidden="true"></i>

        </a>

    </div>

</aside>
