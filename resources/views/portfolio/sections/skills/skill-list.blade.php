@if ($skills->isNotEmpty())

    <div class="bento-cell p-6 sm:p-8">

        <h3 class="editorial-index mb-6 border-b border-[var(--portfolio-border)] pb-4">
            {{ __('Technical Skills') }}
        </h3>

        <div class="divide-y divide-[var(--portfolio-border)]">

            @foreach ($skills->sortByDesc(
                fn ($skill) => $skill->pivot?->proficiency
            ) as $skill)

                <x-portfolio.skill-card :skill="$skill" />

            @endforeach

        </div>

    </div>

@endif
