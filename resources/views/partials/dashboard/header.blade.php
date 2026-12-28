<header class="dashboard-header sticky top-0 z-30">

    <div class="dashboard-topbar-inner flex h-16 items-center justify-between
                gap-3 px-4 md:px-6 lg:px-7">

        <div class="flex min-w-0 items-center gap-3">

            {{-- Mobile Navigation --}}
            <button type="button"
                    id="sidebar-toggle"
                    aria-label="{{ __('Open navigation') }}"
                    aria-controls="dashboard-sidebar-dialog"
                    aria-expanded="false"
                    class="cursor-pointer border border-[var(--dash-border)] p-2
                           text-[var(--dash-muted)] transition
                           hover:border-[var(--dash-accent)] hover:text-[var(--dash-accent)]
                           lg:hidden">

                <i data-lucide="menu" class="h-4.5 w-4.5" aria-hidden="true"></i>

            </button>

            {{-- Breadcrumb + Title --}}
            <div class="flex min-w-0 items-center gap-2.5 text-sm">

                <a href="{{ route('dashboard.index') }}"
                   class="hidden font-mono text-[11px] uppercase tracking-wider
                          text-[var(--dash-muted)] transition hover:text-[var(--dash-accent)] sm:inline">
                    {{ __('Workspace') }}
                </a>

                <span class="hidden text-[var(--dash-border-strong)] sm:inline" aria-hidden="true">/</span>

                <h1 class="font-display truncate text-sm font-bold tracking-tight
                           text-[var(--dash-text)] sm:text-[15px]">

                    @hasSection('page-title')
                        {{ __(trim($__env->yieldContent('page-title'))) }}
                    @else
                        {{ __(trim($__env->yieldContent('title', 'Dashboard'))) }}
                    @endif

                </h1>

            </div>

        </div>

        {{-- Header Actions --}}
        <div class="flex shrink-0 items-center gap-2">

            @include('partials.dashboard.header-actions')

            <div class="hidden h-6 w-px bg-[var(--dash-border)] sm:block"></div>

            @include('partials.dashboard.user-menu')

        </div>

    </div>

</header>
