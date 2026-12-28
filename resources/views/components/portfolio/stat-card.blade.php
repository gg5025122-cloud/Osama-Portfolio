@props([
    'label',
    'value',
    'icon' => 'folder-kanban',
])

<div {{ $attributes->class([
    'portfolio-card rounded-3xl p-5 sm:p-6',
]) }}>

    <div class="flex h-11 w-11 items-center justify-center rounded-xl
                border border-[var(--brand-border)]
                bg-[var(--brand-soft)] text-[var(--portfolio-accent)]">

        <i data-lucide="{{ $icon }}" class="h-5 w-5" aria-hidden="true"></i>

    </div>

    <p class="mt-5 font-mono text-3xl font-extrabold tracking-tight tabular-nums
              text-[var(--portfolio-text)] sm:text-4xl">
        {{ $value }}
    </p>

    <p class="mt-2 text-sm font-medium text-[var(--portfolio-muted)]">
        {{ $label }}
    </p>

</div>
