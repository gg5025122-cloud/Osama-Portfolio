<aside class="poster-invert relative hidden min-h-screen flex-col justify-between
              overflow-hidden border-e border-[var(--auth-border)]
              bg-[#12110f] p-12 text-[#f4f1ea] lg:flex">

    <div aria-hidden="true"
         class="pointer-events-none absolute inset-0 opacity-25"
         style="background-image: linear-gradient(to right, #3d3730 1px, transparent 1px), linear-gradient(to bottom, #3d3730 1px, transparent 1px); background-size: 64px 64px;"></div>

    {{-- Top Masthead --}}
    <div class="relative z-10 flex items-center justify-between border-b border-[#2a2622] pb-6">

        <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
            <span class="h-3 w-3 bg-[#f05a36]" aria-hidden="true"></span>
            <span class="font-display text-base font-bold tracking-[0.12em] text-[#f4f1ea]">
                {{ app()->getLocale() === 'ar' ? 'أسامة شريان' : 'OSAMA SHARYAN' }}
            </span>
        </a>

        <span class="font-mono text-[10px] uppercase tracking-widest text-[#938b7f]">
            EDITION // {{ date('Y') }}
        </span>

    </div>

    {{-- Monumental Graphic Statement --}}
    <div class="relative z-10 max-w-xl">

        <p class="font-mono text-xs font-semibold uppercase tracking-[0.18em] text-[#f05a36]">
            {{ __('Portfolio Management System') }}
        </p>

        <h2 class="font-display mt-5 text-5xl font-bold leading-[1.02] tracking-tight text-[#f4f1ea] xl:text-6xl">
            {{ __('Manage your') }}
            <span class="font-editorial block font-normal text-[#f05a36]">
                {{ __('digital portfolio.') }}
            </span>
        </h2>

        <p class="mt-6 max-w-md text-base leading-relaxed text-[#b0a89b]">
            {{ __('Your projects, skills and professional identity in one place.') }}
        </p>

    </div>

    {{-- Bottom Mark --}}
    <div class="relative z-10 flex items-center justify-between border-t border-[#2a2622] pt-6
                font-mono text-[11px] uppercase tracking-widest text-[#938b7f]">
        <span>ACCESS CONTROL</span>
        <span class="inline-flex items-center gap-2 text-[#f05a36]">
            <i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i>
            ADMIN
        </span>
    </div>

</aside>
