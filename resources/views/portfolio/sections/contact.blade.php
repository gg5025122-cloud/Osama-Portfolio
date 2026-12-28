<section id="contact"
         aria-labelledby="contact-title"
         class="scroll-mt-16 bg-[var(--portfolio-bg-alt)]">

    <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

        <div class="grid items-stretch gap-6 lg:grid-cols-12" data-reveal>

            {{-- Left: Bold Statement Poster --}}
            <div class="poster-invert flex flex-col justify-between bg-[#12110f] p-8 text-[#f4f1ea]
                        sm:p-10 lg:col-span-5 lg:p-12">
                @include('portfolio.sections.contact.information')
            </div>

            {{-- Right: Minimalist Hairline Underline Form --}}
            <div class="bento-cell p-8 sm:p-10 lg:col-span-7 lg:p-12">
                @include('portfolio.sections.contact.form')
            </div>

        </div>

    </div>

</section>
