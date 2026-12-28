<div class="flex h-full flex-col justify-between gap-4">

    <p class="editorial-index">
        {{ __('Connect with me') }}
    </p>

    @if ($socialLinks->isNotEmpty())
        <x-portfolio.social-links :links="$socialLinks" :compact="true" />
    @elseif ($settings->get('contact_email'))
        <a href="mailto:{{ $settings->get('contact_email') }}"
           class="font-mono text-sm text-[var(--portfolio-text-secondary)] hover:text-[var(--accent)]">
            {{ $settings->get('contact_email') }}
        </a>
    @else
        <a href="#contact"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[var(--accent)] hover:underline">
            {{ __('Get in touch') }}
            <i data-lucide="arrow-right" class="h-4 w-4 rtl:rotate-180" aria-hidden="true"></i>
        </a>
    @endif

</div>
