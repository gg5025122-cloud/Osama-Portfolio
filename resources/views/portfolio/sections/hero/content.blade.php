<div class="flex h-full flex-col justify-between">

    {{-- Top Meta Bar --}}
    <div class="mb-10 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--portfolio-border)] pb-5">

        <span class="editorial-index">
            FOLIO — {{ date('Y') }}
        </span>

        @if ($profile?->is_available_for_hire)
            <div class="inline-flex items-center gap-2.5 border border-[var(--accent-border)]
                        bg-[var(--accent-soft)] px-3.5 py-1.5">
                <span class="status-pulse h-2 w-2 rounded-full bg-[var(--accent)]"></span>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-[var(--accent)]">
                    {{ __('Available for opportunities') }}
                </span>
            </div>
        @endif

    </div>

    {{-- Giant Editorial Title --}}
    @php
        $heroOwnerName = $owner?->name ?? 'Osama Mohammed Naji Sharyan';
        $heroDisplayName = ($heroOwnerName === 'Osama Mohammed Naji Sharyan' && app()->getLocale() === 'ar')
            ? 'أسامة محمد ناجي شريان'
            : $heroOwnerName;
    @endphp
    <div class="my-auto">

        <p class="font-editorial text-2xl text-[var(--portfolio-muted)] sm:text-3xl">
            {{ __('Hi, I\'m') }}
        </p>

        <h1 class="font-display mt-2 break-words text-4xl font-bold leading-[0.98]
                   tracking-tight text-[var(--portfolio-text)]
                   sm:text-6xl xl:text-[4.75rem]">
            {{ $heroDisplayName }}<span class="text-[var(--accent)]">.</span>
        </h1>

        @if ($profile?->job_title)
            <h2 class="mt-6 flex items-center gap-3 font-mono text-xs font-semibold
                       uppercase tracking-[0.14em] text-[var(--accent)] sm:text-sm">
                <span class="h-px w-8 bg-[var(--accent)]" aria-hidden="true"></span>
                {{ __($profile->job_title) }}
            </h2>
        @endif

        <p class="mt-5 max-w-2xl text-base leading-relaxed text-[var(--portfolio-muted)] md:text-lg">
            {{ \Illuminate\Support\Str::limit(
                $profile?->bio ? __($profile->bio) : __('Welcome to my personal portfolio.'),
                240
            ) }}
        </p>

    </div>

    {{-- Actions --}}
    @include('portfolio.sections.hero.actions')

</div>
