@props([
    'project',
    'index' => null,
])

@php
    $hasThumbnail = $project->thumbnail &&
        \Illuminate\Support\Facades\Storage::disk('public')
            ->exists($project->thumbnail);
    $num = $index !== null ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<article {{ $attributes->class([
    'bento-cell bento-interactive group flex h-full flex-col overflow-hidden',
]) }}>

    {{-- Top Index Strip --}}
    <div class="flex items-center justify-between border-b border-[var(--portfolio-border)] px-5 py-3">

        <div class="flex items-center gap-3">
            @if ($num)
                <span class="font-mono text-xs font-bold text-[var(--accent)]">{{ $num }}</span>
            @endif
            @if ($project->category)
                <span class="editorial-index">{{ $project->category->name }}</span>
            @endif
        </div>

        @if ($project->is_featured)
            <span class="inline-flex items-center gap-1 font-mono text-[10px] font-bold
                         uppercase tracking-wider text-[var(--accent)]">
                <i data-lucide="star" class="h-3 w-3" aria-hidden="true"></i>
                {{ __('Featured Project') }}
            </span>
        @endif

    </div>

    {{-- Project Visual --}}
    <a href="{{ route('portfolio.projects.show', ['slug' => $project->slug]) }}"
       class="relative block aspect-[16/10] overflow-hidden bg-[var(--portfolio-surface)]">

        @if ($hasThumbnail)

            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 ease-out
                       group-hover:scale-[1.03]"
            >

        @else

            <div class="poster-invert flex h-full w-full flex-col items-center justify-center
                        gap-3 bg-[#12110f] p-6 text-[#f4f1ea]">
                <i data-lucide="folder-kanban" class="h-10 w-10 text-[#f05a36]" aria-hidden="true"></i>
                <span class="font-mono text-[10px] uppercase tracking-widest text-[#938b7f]">
                    {{ __('Project Preview Placeholder') }}
                </span>
            </div>

        @endif

    </a>

    {{-- Editorial Content --}}
    <div class="flex flex-1 flex-col p-6">

        <h3 class="font-display break-words text-2xl font-bold leading-tight tracking-tight
                   text-[var(--portfolio-text)] transition-colors group-hover:text-[var(--accent)]">
            {{ $project->title }}
        </h3>

        @if ($project->summary)
            <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-[var(--portfolio-muted)]">
                {{ $project->summary }}
            </p>
        @endif

        @if ($project->technologies->isNotEmpty())
            <div class="mt-5 flex flex-wrap gap-1.5">
                @foreach ($project->technologies as $technology)
                    <span class="border border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]
                                 px-2 py-0.5 font-mono text-[10px] font-medium text-[var(--portfolio-muted)]">
                        {{ $technology->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="flex-1"></div>

        <a href="{{ route('portfolio.projects.show', ['slug' => $project->slug]) }}"
           class="mt-6 flex items-center justify-between border-t border-[var(--portfolio-border)] pt-4
                  font-mono text-xs font-bold uppercase tracking-wider
                  text-[var(--portfolio-text)] transition-colors
                  group-hover:border-[var(--accent)] group-hover:text-[var(--accent)]">

            <span>{{ __('View Details') }}</span>

            <i data-lucide="arrow-up-right"
               class="h-4 w-4 transition-transform duration-200
                      group-hover:-translate-y-0.5 group-hover:translate-x-0.5 rtl:-scale-x-100"
               aria-hidden="true"></i>

        </a>

    </div>

</article>
