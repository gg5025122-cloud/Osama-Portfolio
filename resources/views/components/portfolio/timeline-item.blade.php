@props([
    'title',
    'subtitle' => null,
    'period' => null,
    'detail' => null,
    'description' => null,
    'note' => null,
    'current' => false,
])

<li class="ledger-row group px-2 py-7 sm:px-4">

    <article {{ $attributes->class([
        'grid grid-cols-1 gap-4 lg:grid-cols-12 lg:gap-8',
    ]) }}>

        {{-- Date Column (Swiss Ledger) --}}
        <div class="lg:col-span-3">
            @if ($period)
                <p class="inline-flex items-center gap-2 font-mono text-xs font-semibold
                          uppercase tracking-wider text-[var(--portfolio-muted)]">
                    @if ($current)
                        <span class="status-pulse h-2 w-2 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                    @endif
                    <span>{{ $period }}</span>
                </p>
            @endif

            @if ($note)
                <p class="mt-2.5 inline-flex border border-[var(--accent-border)]
                          bg-[var(--accent-soft)] px-2.5 py-0.5 font-mono text-[10px]
                          font-semibold uppercase tracking-wider text-[var(--accent)]">
                    {{ $note }}
                </p>
            @endif
        </div>

        {{-- Role / Degree & Organization --}}
        <div class="min-w-0 lg:col-span-9">

            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h3 class="font-display text-xl font-bold tracking-tight text-[var(--portfolio-text)]
                           transition-colors group-hover:text-[var(--accent)] sm:text-2xl">
                    {{ $title }}
                </h3>
                @if ($subtitle)
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--portfolio-text-secondary)]">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @if ($detail)
                <p class="mt-1.5 text-sm font-medium text-[var(--portfolio-muted)]">
                    {{ $detail }}
                </p>
            @endif

            @if ($description)
                <div class="mt-4 max-w-3xl whitespace-pre-line break-words text-sm leading-relaxed text-[var(--portfolio-muted)]">{{ $description }}</div>
            @endif

        </div>

    </article>

</li>
