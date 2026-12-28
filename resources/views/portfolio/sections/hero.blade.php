<section id="hero"
         class="relative scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]">

    <div class="mx-auto max-w-[1440px] px-5 py-6 sm:px-8 sm:py-8 lg:px-12 lg:py-10">

        {{-- Architectural Asymmetric Bento Grid --}}
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:gap-4">

            {{-- Primary Statement Cell (8 Cols) --}}
            <div class="bento-cell relative flex min-h-[26rem] flex-col justify-between overflow-hidden
                        p-7 sm:p-10 lg:col-span-8 lg:min-h-[34rem] lg:p-12">

                <div aria-hidden="true" class="swiss-grid-bg pointer-events-none absolute inset-0"></div>

                <div class="relative z-10">
                    @include('portfolio.sections.hero.content')
                </div>

            </div>

            {{-- Exhibition Portrait Cell (4 Cols) --}}
            <div class="bento-cell flex flex-col justify-between overflow-hidden lg:col-span-4">
                @include('portfolio.sections.hero.portrait')
            </div>

            {{-- Bottom Bento Strip: Quick Stats + Social + Status --}}
            <div class="bento-cell grid grid-cols-2 divide-x divide-[var(--portfolio-border)]
                        sm:grid-cols-4 lg:col-span-8 rtl:divide-x-reverse">

                <div class="p-5 sm:p-6">
                    <p class="editorial-index">01 / {{ __('Projects') }}</p>
                    <p class="font-display mt-3 text-3xl font-bold tabular-nums text-[var(--portfolio-text)] sm:text-4xl">
                        {{ $projects->count() }}
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    <p class="editorial-index">02 / {{ __('Skills') }}</p>
                    <p class="font-display mt-3 text-3xl font-bold tabular-nums text-[var(--portfolio-text)] sm:text-4xl">
                        {{ $skills->count() }}
                    </p>
                </div>

                <div class="border-t border-[var(--portfolio-border)] p-5 sm:border-t-0 sm:p-6">
                    <p class="editorial-index">03 / {{ __('Experiences') }}</p>
                    <p class="font-display mt-3 text-3xl font-bold tabular-nums text-[var(--portfolio-text)] sm:text-4xl">
                        {{ $experiences->count() }}
                    </p>
                </div>

                <div class="border-t border-[var(--portfolio-border)] p-5 sm:border-t-0 sm:p-6">
                    <p class="editorial-index">04 / {{ __('Certificates') }}</p>
                    <p class="font-display mt-3 text-3xl font-bold tabular-nums text-[var(--portfolio-text)] sm:text-4xl">
                        {{ $certificates->count() }}
                    </p>
                </div>

            </div>

            {{-- Social / Connect Bento Cell --}}
            <div class="bento-cell flex flex-col justify-between p-5 sm:p-6 lg:col-span-4">
                @include('portfolio.sections.hero.social')
            </div>

        </div>

    </div>

</section>
