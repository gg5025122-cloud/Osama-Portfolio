@if ($technologies->isNotEmpty())

    <div class="poster-invert border border-[#2a2622] bg-[#12110f] p-6 text-[#f4f1ea] sm:p-8">

        <div class="mb-6 flex items-center justify-between border-b border-[#2a2622] pb-4">
            <h3 class="font-mono text-[11px] font-semibold uppercase tracking-[0.14em] text-[#b0a89b]">
                {{ __('Technologies & Tools') }}
            </h3>
            <span class="h-2 w-2 bg-[#f05a36]" aria-hidden="true"></span>
        </div>

        <div class="flex flex-wrap gap-2">

            @foreach ($technologies as $technology)

                <div class="inline-flex items-center gap-2 border border-[#2a2622]
                            bg-[#1a1816] px-3.5 py-2.5 text-sm font-medium text-[#f4f1ea]
                            transition hover:border-[#f05a36] hover:bg-[#f05a36] hover:text-white">

                    <i data-lucide="cpu" class="h-3.5 w-3.5 text-[#f05a36] opacity-90" aria-hidden="true"></i>

                    <span>{{ $technology->name }}</span>

                </div>

            @endforeach

        </div>

    </div>

@endif
