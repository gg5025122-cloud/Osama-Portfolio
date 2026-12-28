@if ($skills->isNotEmpty() || $technologies->isNotEmpty())

    <section id="skills"
             class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg-alt)]">

        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

            {{-- Section Heading --}}
            <div class="mb-14 flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>

                <div>
                    <p class="editorial-index">04 — {{ __('Skills & Technologies') }}</p>
                    <h2 class="font-display mt-3 text-4xl font-bold leading-[1.05] tracking-tight
                               text-[var(--portfolio-text)] sm:text-5xl">
                        {{ __('My technical expertise.') }}
                    </h2>
                </div>

                <span class="font-mono text-xs text-[var(--portfolio-muted)]">
                    {{ $skills->count() }} {{ __('Skills') }} / {{ $technologies->count() }} {{ __('Technologies') }}
                </span>

            </div>

            <div class="grid items-start gap-8 lg:grid-cols-12" data-reveal>

                <div class="min-w-0 lg:col-span-7">
                    @include('portfolio.sections.skills.skill-list')
                </div>

                <div class="min-w-0 lg:col-span-5">
                    @include('portfolio.sections.skills.technologies')
                </div>

            </div>

        </div>

    </section>

@endif
