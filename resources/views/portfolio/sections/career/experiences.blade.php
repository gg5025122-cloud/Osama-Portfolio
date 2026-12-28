@if ($experiences->isNotEmpty())

    <div class="min-w-0">

        <div class="mb-4 flex items-center gap-3 border-b border-[var(--portfolio-border-strong)] pb-4">
            <i data-lucide="briefcase-business" class="h-4.5 w-4.5 text-[var(--accent)]" aria-hidden="true"></i>
            <h3 class="font-mono text-xs font-bold uppercase tracking-[0.14em] text-[var(--portfolio-text)]">
                {{ __('Work Experience') }}
            </h3>
        </div>

        <ol class="divide-y divide-[var(--portfolio-border)] border-b border-[var(--portfolio-border)]">

            @foreach ($experiences->sortByDesc('start_date') as $experience)

                @php
                    $period = collect([
                        $experience->start_date?->translatedFormat('M Y'),
                        $experience->is_current
                            ? __('Present')
                            : $experience->end_date?->translatedFormat('M Y'),
                    ])->filter()->implode(' — ');
                @endphp

                <x-portfolio.timeline-item
                    :title="$experience->role"
                    :subtitle="$experience->company_name"
                    :period="$period"
                    :detail="$experience->location"
                    :description="$experience->description"
                    :current="$experience->is_current"
                    :note="$experience->is_current ? __('Current Position') : null"
                />

            @endforeach

        </ol>

    </div>

@endif
