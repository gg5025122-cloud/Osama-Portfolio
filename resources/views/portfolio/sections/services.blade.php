@php
    $services = [
        [
            'icon' => 'code-xml',
            'title' => 'Web Development (Placeholder)',
            'description' => 'Editable service placeholder. Replace this description with the web development services you actually offer.',
        ],
        [
            'icon' => 'layers',
            'title' => 'Software Solutions (Placeholder)',
            'description' => 'Editable service placeholder. Customize this card with your software engineering, IT, or technical focus areas.',
        ],
        [
            'icon' => 'wrench',
            'title' => 'Technical Support & IT (Placeholder)',
            'description' => 'Editable service placeholder. Update or remove this item anytime to match your real skills and services.',
        ],
    ];
@endphp

<section id="services"
         aria-labelledby="services-title"
         class="scroll-mt-16 border-b border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]">

    <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 lg:px-12 lg:py-28">

        {{-- Section Heading --}}
        <div class="mb-14 flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>

            <div>
                <p class="editorial-index">03 — {{ __('Services') }}</p>
                <h2 id="services-title"
                    class="font-display mt-3 text-4xl font-bold leading-[1.05] tracking-tight
                           text-[var(--portfolio-text)] sm:text-5xl">
                    {{ __('What I Can Offer.') }}
                </h2>
            </div>

            <p class="max-w-md text-sm leading-relaxed text-[var(--portfolio-muted)]">
                {{ __('Placeholder services section ready to be customized with your actual services.') }}
            </p>

        </div>

        {{-- Full-Width Horizontal Editorial Ledger Rows --}}
        <div class="divide-y divide-[var(--portfolio-border)] border-y border-[var(--portfolio-border)]" data-reveal>

            @foreach ($services as $index => $service)

                <article class="ledger-row group grid grid-cols-1 gap-5 px-2 py-8 sm:px-4
                                lg:grid-cols-12 lg:items-center lg:gap-8 lg:py-10">

                    <div class="flex items-center gap-4 lg:col-span-2">
                        <span class="font-mono text-2xl font-bold tabular-nums text-[var(--accent)]">
                            0{{ $index + 1 }}
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center border border-[var(--portfolio-border)]
                                     text-[var(--portfolio-muted)] transition-colors
                                     group-hover:border-[var(--accent)] group-hover:bg-[var(--accent)] group-hover:text-white">
                            <i data-lucide="{{ $service['icon'] }}" class="h-4.5 w-4.5" aria-hidden="true"></i>
                        </span>
                    </div>

                    <h3 class="font-display text-2xl font-bold tracking-tight text-[var(--portfolio-text)]
                               transition-colors group-hover:text-[var(--accent)]
                               sm:text-3xl lg:col-span-4">
                        {{ __($service['title']) }}
                    </h3>

                    <p class="text-sm leading-relaxed text-[var(--portfolio-muted)] lg:col-span-4">
                        {{ __($service['description']) }}
                    </p>

                    <div class="flex lg:col-span-2 lg:justify-end">
                        <span class="inline-flex items-center border border-[var(--portfolio-border-strong)]
                                     px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-wider
                                     text-[var(--portfolio-muted)]">
                            {{ __('Editable Placeholder') }}
                        </span>
                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>
