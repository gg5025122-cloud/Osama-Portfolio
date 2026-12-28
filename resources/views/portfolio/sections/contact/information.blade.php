<div class="flex h-full flex-col justify-between gap-12">

    <div>

        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-[#f05a36]">
            08 — {{ __('Contact') }}
        </p>

        <h2 id="contact-title"
            class="font-display mt-4 text-4xl font-bold leading-[1.04] tracking-tight text-[#f4f1ea] sm:text-5xl">
            {{ __('Let\'s work together.') }}
        </h2>

        <p class="mt-5 max-w-md text-base leading-relaxed text-[#b0a89b]">
            {{ __('Have a project, opportunity, or question? Feel free to send me a message.') }}
        </p>

    </div>

    <div class="space-y-5 border-t border-[#2a2622] pt-8">

        @if ($settings->get('contact_email'))
            <div>
                <p class="font-mono text-[10px] uppercase tracking-widest text-[#938b7f]">
                    {{ __('Email') }}
                </p>
                <a href="mailto:{{ $settings->get('contact_email') }}"
                   class="mt-1 inline-flex items-center gap-2 break-all font-display text-lg font-bold
                          text-[#f4f1ea] transition hover:text-[#f05a36]">
                    {{ $settings->get('contact_email') }}
                    <i data-lucide="arrow-up-right" class="h-4 w-4 shrink-0 text-[#f05a36] rtl:-scale-x-100" aria-hidden="true"></i>
                </a>
            </div>
        @endif

        @if ($profile?->location)
            <div>
                <p class="font-mono text-[10px] uppercase tracking-widest text-[#938b7f]">
                    {{ __('Location') }}
                </p>
                <p class="mt-1 text-base font-medium text-[#f4f1ea]">
                    {{ $profile->location }}
                </p>
            </div>
        @endif

        @if ($profile?->is_available_for_hire)
            <div class="inline-flex items-center gap-2.5 border border-[#f05a36]/40 bg-[#f05a36]/10 px-3.5 py-2">
                <span class="status-pulse h-2 w-2 rounded-full bg-[#f05a36]"></span>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-[#f05a36]">
                    {{ __('Available for opportunities') }}
                </span>
            </div>
        @endif

    </div>

</div>
