<header class="mb-12">

    <div class="flex flex-wrap items-center gap-4">

        @if ($project->category)
            <span class="editorial-index text-[var(--accent)]">
                {{ $project->category->name }}
            </span>
        @endif

        @if ($project->is_featured)
            <span class="inline-flex items-center gap-1.5 border border-[var(--accent-border)]
                         bg-[var(--accent-soft)] px-2.5 py-1 font-mono text-[10px]
                         font-bold uppercase tracking-wider text-[var(--accent)]">
                <i data-lucide="star" class="h-3 w-3" aria-hidden="true"></i>
                {{ __('Featured Project') }}
            </span>
        @endif

    </div>

    <h1 class="font-display mt-5 break-words text-4xl font-bold leading-[1.02] tracking-tight
               text-[var(--portfolio-text)] md:text-6xl lg:text-7xl">
        {{ $project->title }}<span class="text-[var(--accent)]">.</span>
    </h1>

    @if ($project->summary)
        <p class="mt-6 max-w-3xl text-lg leading-relaxed text-[var(--portfolio-muted)]">
            {{ $project->summary }}
        </p>
    @endif

</header>
