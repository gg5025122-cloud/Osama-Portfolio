@props([
    'skill',
])

@php
    $level = $skill->pivot?->proficiency;

    $percentage = is_numeric($level)
        ? max(0, min(100, (int) $level))
        : null;
@endphp

<div {{ $attributes->class(['py-4 first:pt-0 last:pb-0']) }}>

    <div class="flex items-baseline justify-between gap-4">

        <h3 class="font-display break-words text-base font-bold text-[var(--portfolio-text)]">
            {{ $skill->name }}
        </h3>

        @if ($percentage !== null)
            <span class="font-mono text-xs font-bold tabular-nums text-[var(--accent)]">
                {{ $percentage }}%
            </span>
        @elseif ($level)
            <span class="font-mono text-xs font-medium text-[var(--accent)]">
                {{ $level }}
            </span>
        @endif

    </div>

    @if ($percentage !== null)
        <progress value="{{ $percentage }}"
                  max="100"
                  aria-label="{{ __(':name proficiency', ['name' => $skill->name]) }}"
                  class="skill-progress mt-2.5 block">
            {{ $percentage }}%
        </progress>
    @endif

</div>
