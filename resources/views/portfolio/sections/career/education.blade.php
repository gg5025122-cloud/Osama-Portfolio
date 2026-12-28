@if ($educations->isNotEmpty())

    <div class="min-w-0">

        <div class="mb-4 flex items-center gap-3 border-b border-[var(--portfolio-border-strong)] pb-4">
            <i data-lucide="graduation-cap" class="h-4.5 w-4.5 text-[var(--accent)]" aria-hidden="true"></i>
            <h3 class="font-mono text-xs font-bold uppercase tracking-[0.14em] text-[var(--portfolio-text)]">
                {{ __('Education') }}
            </h3>
        </div>

        <ol class="divide-y divide-[var(--portfolio-border)] border-b border-[var(--portfolio-border)]">

            @foreach ($educations->sortByDesc('start_date') as $education)

                @php
                    $period = collect([
                        $education->start_date?->translatedFormat('M Y'),
                        $education->end_date?->translatedFormat('M Y'),
                    ])->filter()->implode(' — ');
                @endphp

                <x-portfolio.timeline-item
                    :title="$education->degree"
                    :subtitle="$education->institution"
                    :period="$period"
                    :detail="$education->field_of_study"
                    :note="$education->grade !== null
                        ? __('Grade: :grade', ['grade' => $education->grade])
                        : null"
                />

            @endforeach

        </ol>

    </div>

@endif
