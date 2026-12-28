<div class="mt-10 flex flex-wrap items-center gap-3">

    {{-- View Projects --}}
    @if ($projects->isNotEmpty())

        <a href="#projects"
           class="btn-vermilion inline-flex items-center justify-center gap-2.5
                  px-6 py-3.5 text-sm font-semibold">

            {{ __('View Projects') }}

            <i data-lucide="arrow-right"
               class="h-4 w-4 rtl:rotate-180"
               aria-hidden="true"></i>

        </a>

    @endif

    {{-- Contact Button --}}
    <a href="{{ route('portfolio.index') }}#contact"
       class="btn-monolith inline-flex items-center justify-center gap-2.5
              px-6 py-3.5 text-sm font-semibold">

        <i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i>

        {{ __('Contact Me') }}

    </a>

    {{-- CV Download --}}
    @if (
        $profile?->cv_file &&
        \Illuminate\Support\Facades\Storage::disk('public')
            ->exists($profile->cv_file)
    )

        <a href="{{ asset('storage/' . $profile->cv_file) }}"
           download
           class="btn-editorial-outline inline-flex items-center justify-center gap-2.5
                  px-6 py-3.5 text-sm font-semibold">

            <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>

            {{ __('Download CV') }}

        </a>

    @endif

</div>
