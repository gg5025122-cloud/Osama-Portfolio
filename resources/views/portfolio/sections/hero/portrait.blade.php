<div class="flex h-full flex-col">

    {{-- Frame Header --}}
    <div class="flex items-center justify-between border-b border-[var(--portfolio-border)] px-4 py-3">
        <span class="editorial-index">FIG. 01 — PORTRAIT</span>
        @if ($profile?->location)
            <span class="font-mono text-[10px] uppercase tracking-wider text-[var(--portfolio-muted)]">
                {{ $profile->location }}
            </span>
        @endif
    </div>

    {{-- Image Frame --}}
    <div class="relative flex-1 overflow-hidden bg-[var(--portfolio-surface)] min-h-[22rem]">

        @if (
            $profile?->avatar &&
            \Illuminate\Support\Facades\Storage::disk('public')
                ->exists($profile->avatar)
        )

            <img
                src="{{ asset('storage/' . $profile->avatar) }}"
                alt="{{ $owner?->name ?? __('Portfolio owner') }}"
                class="h-full w-full object-cover grayscale-[15%] transition duration-500 hover:grayscale-0"
                fetchpriority="high"
            >

        @else

            @php
                $portraitOwnerName = $owner?->name ?? 'Osama Mohammed Naji Sharyan';
                $isDefaultPortraitOwner = $portraitOwnerName === 'Osama Mohammed Naji Sharyan';
                $initials = $isDefaultPortraitOwner
                    ? 'OS'
                    : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($portraitOwnerName, 0, 1));
                $captionName = $isDefaultPortraitOwner
                    ? (app()->getLocale() === 'ar' ? 'أسامة شريان' : 'Osama Sharyan')
                    : $portraitOwnerName;
            @endphp
            <div class="poster-invert relative flex h-full min-h-[22rem] w-full flex-col
                        items-center justify-between bg-[#12110f] p-8 text-[#f4f1ea]">

                <div class="flex w-full items-center justify-between font-mono text-[10px] uppercase tracking-widest text-[#b0a89b]">
                    <span>ARCHIVE</span>
                    <span class="h-2 w-2 bg-[#f05a36]" aria-hidden="true"></span>
                </div>

                <div class="text-center">
                    <span class="font-display block text-[7rem] font-bold leading-none tracking-tighter text-[#f4f1ea] sm:text-[8.5rem]">
                        {{ $initials }}<span class="text-[#f05a36]">.</span>
                    </span>
                </div>

                <div class="w-full border-t border-[#2a2622] pt-4">
                    <p class="font-display text-base font-bold text-[#f4f1ea]">{{ $captionName }}</p>
                    <p class="mt-0.5 font-mono text-[10px] uppercase tracking-widest text-[#938b7f]">
                        {{ __('Profile Photo Placeholder') }}
                    </p>
                </div>

            </div>

        @endif

    </div>

</div>
