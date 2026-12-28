@if ($projects->isNotEmpty())

    <section id="projects"
             class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]">

        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

            {{-- Section Heading --}}
            <div class="mb-12 flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>

                <div>
                    <p class="editorial-index">05 — {{ __('Portfolio') }}</p>
                    <h2 class="font-display mt-3 text-4xl font-bold leading-[1.05] tracking-tight
                               text-[var(--portfolio-text)] sm:text-5xl">
                        {{ __('Selected Projects.') }}
                    </h2>
                </div>

                <p class="max-w-md text-sm leading-relaxed text-[var(--portfolio-muted)]">
                    {{ __('Explore my projects, technical solutions, and practical experience.') }}
                </p>

            </div>

            {{-- Category Underline Tabs --}}
            @include('portfolio.sections.projects.filters')

            {{-- Projects Exhibition Grid --}}
            <div data-reveal>
                @include('portfolio.sections.projects.grid')
            </div>

        </div>

    </section>

@endif
