@if ($certificates->isNotEmpty())

    <section id="certificates"
             aria-labelledby="certificates-title"
             class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]">

        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

            {{-- Section Heading --}}
            <div class="mb-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>

                <div>
                    <p class="editorial-index">07 — {{ __('Certifications') }}</p>
                    <h2 id="certificates-title"
                        class="font-display mt-3 text-4xl font-bold leading-[1.05] tracking-tight
                               text-[var(--portfolio-text)] sm:text-5xl">
                        {{ __('Professional Certifications.') }}
                    </h2>
                </div>

                <p class="max-w-md text-sm leading-relaxed text-[var(--portfolio-muted)]">
                    {{ __('My professional qualifications and continuous learning.') }}
                </p>

            </div>

            {{-- Archival Certificate Grid --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-reveal>

                @foreach ($certificates->sortByDesc('issue_date') as $certificate)

                    <x-portfolio.certificate-card :certificate="$certificate" />

                @endforeach

            </div>

        </div>

    </section>

@endif
