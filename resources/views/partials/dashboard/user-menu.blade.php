<div class="relative">

    <button type="button"
            id="user-menu-toggle"
            aria-label="{{ __('User menu') }}"
            aria-expanded="false"
            aria-controls="user-dropdown"
            class="flex cursor-pointer items-center gap-2.5 px-1.5 py-1 transition
                   hover:bg-[var(--dash-hover)]">

        <div class="flex h-8 w-8 shrink-0 items-center justify-center
                    bg-[var(--dash-text)] font-mono text-xs font-bold text-[var(--dash-bg)]">
            {{ \Illuminate\Support\Str::substr(auth()->user()?->name ?? 'O', 0, 1) }}
        </div>

        <div class="hidden text-start md:block">
            <p class="text-xs font-bold leading-tight text-[var(--dash-text)]">
                {{ auth()->user()?->name ?? 'Osama' }}
            </p>
            <p class="font-mono text-[9px] uppercase tracking-wider text-[var(--dash-muted)]">
                {{ __('Administrator') }}
            </p>
        </div>

        <i data-lucide="chevron-down"
           class="hidden h-3.5 w-3.5 text-[var(--dash-muted)] md:block"
           aria-hidden="true"></i>

    </button>

    <div id="user-dropdown"
         class="dashboard-panel absolute end-0 top-full z-50 mt-2 hidden w-56 p-1.5 shadow-xl">

        <div class="mb-1 border-b border-[var(--dash-border)] px-3 py-2.5">
            <p class="text-xs font-bold text-[var(--dash-text)]">
                {{ auth()->user()?->name ?? 'Osama' }}
            </p>
            <p class="mt-0.5 truncate font-mono text-[10px] text-[var(--dash-muted)]">
                {{ auth()->user()?->email ?? __('Preview mode') }}
            </p>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('dashboard.profile.edit'))
            <a href="{{ route('dashboard.profile.edit') }}"
               class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium
                      text-[var(--dash-text)] transition hover:bg-[var(--dash-hover)]">
                <i data-lucide="user-round" class="h-3.5 w-3.5 text-[var(--dash-muted)]" aria-hidden="true"></i>
                {{ __('My Profile') }}
            </a>
        @endif

        @if (auth()->check() && \Illuminate\Support\Facades\Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" class="mt-0.5">
                @csrf
                <button type="submit"
                        class="flex w-full cursor-pointer items-center gap-2.5 px-3 py-2 text-start
                               text-xs font-medium text-rose-500 transition hover:bg-rose-500/10">
                    <i data-lucide="log-out" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    {{ __('Logout') }}
                </button>
            </form>
        @endif

    </div>

</div>
