@if ($experiences->isNotEmpty() || $educations->isNotEmpty())

    <section id="career"
             class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg-alt)]">

        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

            {{-- Section Heading --}}
            <div class="mb-14" data-reveal>
                <p class="editorial-index">06 — {{ __('My Journey') }}</p>
                <h2 class="font-display mt-3 text-4xl font-bold leading-[1.05] tracking-tight
                           text-[var(--portfolio-text)] sm:text-5xl">
                    {{ __('Experience & Education.') }}
                </h2>
            </div>

            {{-- Stacked Minimalist Swiss Ledgers --}}
            <div class="space-y-16" data-reveal>

                @include('portfolio.sections.career.experiences')

                @include('portfolio.sections.career.education')

            </div>

        </div>

    </section>

@endif
