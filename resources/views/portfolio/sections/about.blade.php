@if ($profile)

    <section id="about"
             class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg-alt)]">

        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

            <div class="grid items-start gap-12 lg:grid-cols-12 lg:gap-16">

                {{-- Sticky Editorial Index Column --}}
                <div class="lg:sticky lg:top-24 lg:col-span-4" data-reveal>

                    <p class="editorial-index">
                        02 — {{ __('About Me') }}
                    </p>

                    <h2 class="font-display mt-4 text-4xl font-bold leading-[1.05] tracking-tight
                               text-[var(--portfolio-text)] sm:text-5xl">
                        {{ __('Get to know me.') }}
                    </h2>

                    <div class="mt-6 h-0.5 w-14 bg-[var(--accent)]"></div>

                </div>

                {{-- Magazine Biography + Dossier Table --}}
                <div class="min-w-0 lg:col-span-8" data-reveal>
                    @include('portfolio.sections.about.biography')
                </div>

            </div>

        </div>

    </section>

@endif
