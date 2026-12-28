<div class="min-w-0 space-y-10">

    {{-- Professional Title --}}
    @if ($profile->job_title)
        <h3 class="font-display text-2xl font-bold leading-snug tracking-tight
                   text-[var(--portfolio-text)] md:text-3xl">
            {{ __($profile->job_title) }}
        </h3>
    @endif

    {{-- Full Biography --}}
    @if ($profile->bio)
        <div class="whitespace-pre-line break-words text-lg leading-[1.9]
                    text-[var(--portfolio-text-secondary)]">{{ __($profile->bio) }}</div>
    @endif

    {{-- Swiss Key-Value Dossier Ledger --}}
    @php
        $aboutOwnerName = $owner->name;
        $aboutDisplayName = ($aboutOwnerName === 'Osama Mohammed Naji Sharyan' && app()->getLocale() === 'ar')
            ? 'أسامة محمد ناجي شريان'
            : $aboutOwnerName;
    @endphp
    <dl class="divide-y divide-[var(--portfolio-border)] border-y border-[var(--portfolio-border)]">

        <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:items-center">
            <dt class="editorial-index">{{ __('Full Name') }}</dt>
            <dd class="font-display text-base font-bold text-[var(--portfolio-text)] sm:col-span-2">
                {{ $aboutDisplayName }}
            </dd>
        </div>

        @if ($profile->location)
            <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:items-center">
                <dt class="editorial-index">{{ __('Location') }}</dt>
                <dd class="inline-flex items-center gap-2 text-base font-semibold text-[var(--portfolio-text)] sm:col-span-2">
                    <i data-lucide="map-pin" class="h-4 w-4 text-[var(--accent)]" aria-hidden="true"></i>
                    {{ $profile->location }}
                </dd>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:items-center">
            <dt class="editorial-index">{{ __('Availability') }}</dt>
            <dd class="sm:col-span-2">
                <span @class([
                    'inline-flex items-center gap-2.5 text-sm font-semibold',
                    'text-[var(--accent)]' => $profile->is_available_for_hire,
                    'text-[var(--portfolio-muted)]' => !$profile->is_available_for_hire,
                ])>
                    @if ($profile->is_available_for_hire)
                        <span class="status-pulse h-2 w-2 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                    @endif
                    {{ $profile->is_available_for_hire
                        ? __('Available for opportunities')
                        : __('Not currently available') }}
                </span>
            </dd>
        </div>

    </dl>

</div>
