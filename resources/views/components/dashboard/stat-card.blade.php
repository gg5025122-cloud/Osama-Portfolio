@props([
    'label',
    'value',
    'icon' => 'layout-dashboard',
    'color' => 'indigo',
    'description' => null,
    'href' => null,
])

<article {{ $attributes->class([
    'group relative flex h-full min-w-0 flex-col bg-[var(--dash-panel)] p-5',
    'border border-[var(--dash-border)]',
    'transition-colors duration-150 hover:bg-[var(--dash-hover)]',
]) }}>

    <div class="flex items-center justify-between gap-2">

        <span class="inline-flex items-center gap-2 font-mono text-[10px] font-semibold
                     uppercase tracking-wider text-[var(--dash-muted)]">
            <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5 text-[var(--dash-accent)]" aria-hidden="true"></i>
            <span class="truncate">{{ $label }}</span>
        </span>

        @if ($href)
            <a href="{{ $href }}"
               aria-label="View {{ $label }}"
               title="View {{ $label }}"
               class="text-[var(--dash-muted)] transition hover:text-[var(--dash-accent)]">
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 rtl:-scale-x-100" aria-hidden="true"></i>
            </a>
        @endif

    </div>

    <p class="font-display mt-4 text-3xl font-bold tracking-tight tabular-nums text-[var(--dash-text)]">
        {{ number_format($value) }}
    </p>

    @if ($description)
        <p class="mt-2 text-xs leading-relaxed text-[var(--dash-muted)]">
            {{ $description }}
        </p>
    @endif

</article>
