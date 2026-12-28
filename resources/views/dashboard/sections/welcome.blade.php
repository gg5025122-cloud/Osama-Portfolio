<section class="dashboard-panel overflow-hidden">

    <div class="flex flex-col justify-between gap-6 p-6 md:p-7 xl:flex-row xl:items-center">

        <div>
            <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.16em] text-[var(--dash-accent)]">
                {{ now()->translatedFormat('l, F j, Y') }}
            </p>

            <h2 class="font-display mt-2 text-2xl font-bold tracking-tight
                       text-[var(--dash-text)] md:text-3xl">
                {{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}
            </h2>

            <p class="mt-1.5 text-sm text-[var(--dash-muted)]">
                {{ __('Manage your portfolio, projects and professional information.') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">

            <a href="{{ route('dashboard.projects.create') }}"
               class="inline-flex items-center gap-2 bg-[var(--dash-accent)] px-4 py-2.5
                      font-mono text-xs font-bold uppercase tracking-wider text-white
                      transition hover:brightness-110">
                <i data-lucide="plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                {{ __('New Project') }}
            </a>

            <a href="{{ route('dashboard.profile.edit') }}"
               class="inline-flex items-center gap-2 border border-[var(--dash-border-strong)]
                      px-4 py-2.5 font-mono text-xs font-semibold uppercase tracking-wider
                      text-[var(--dash-text)] transition hover:border-[var(--dash-text)]">
                <i data-lucide="user-round" class="h-3.5 w-3.5" aria-hidden="true"></i>
                {{ __('Edit Profile') }}
            </a>

            <a href="{{ route('portfolio.index') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 border border-[var(--dash-border)]
                      px-4 py-2.5 font-mono text-xs font-semibold uppercase tracking-wider
                      text-[var(--dash-muted)] transition
                      hover:border-[var(--dash-accent)] hover:text-[var(--dash-accent)]">
                <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                {{ __('Portfolio') }}
            </a>

        </div>

    </div>

</section>
