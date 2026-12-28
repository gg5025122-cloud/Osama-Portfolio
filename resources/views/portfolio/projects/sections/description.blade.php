@if ($project->description)

    <article class="bento-cell p-7 sm:p-10">

        <h2 class="editorial-index mb-6 border-b border-[var(--portfolio-border)] pb-4">
            {{ __('Project Overview') }}
        </h2>

        <div class="whitespace-pre-line break-words text-base leading-[1.9]
                    text-[var(--portfolio-text-secondary)]">{{ $project->description }}</div>

    </article>

@endif
