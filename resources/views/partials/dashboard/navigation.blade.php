<nav class="min-h-0 flex-1 space-y-6 overflow-y-auto px-3 py-5"
     aria-label="{{ __('Dashboard navigation') }}">

    @php
        $groups = collect(config('navigation.dashboard', []))
            ->filter(fn ($item) =>
                \Illuminate\Support\Facades\Route::has($item['route'])
            )
            ->groupBy('group');
    @endphp

    @foreach ($groups as $group => $items)

        <div class="space-y-0.5">

            <p class="mb-2 px-3 font-mono text-[9px] font-bold uppercase tracking-[0.16em]
                      text-[var(--dash-muted)]">
                {{ __($group === 'System' ? 'System section' : $group) }}
            </p>

            @foreach ($items as $item)

                @php
                    $active = request()->routeIs($item['active'] ?? $item['route']);
                @endphp

                <a href="{{ route($item['route']) }}"

                   @if (request()->routeIs($item['route']))
                       aria-current="page"
                   @endif

                   @class([
                       'group relative flex items-center gap-2.5 px-3 py-2 text-[13px] transition-colors',

                       'bg-[var(--dash-accent-soft)] text-[var(--dash-accent)] font-semibold'
                           => $active,

                       'font-medium text-[var(--dash-muted)] hover:bg-[var(--dash-hover)] hover:text-[var(--dash-text)]'
                           => !$active,
                   ])>

                    @if ($active)
                        <span class="absolute inset-y-0 start-0 w-[2px] bg-[var(--dash-accent)]"
                              aria-hidden="true"></span>
                    @endif

                    <i data-lucide="{{ $item['icon'] }}"
                       class="h-4 w-4 shrink-0"
                       aria-hidden="true"></i>

                    <span class="truncate">
                        {{ __($item['label']) }}
                    </span>

                </a>

            @endforeach

        </div>

    @endforeach

</nav>
