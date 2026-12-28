@props(['certificate'])

@php
    $credentialUrl = $certificate->credential_url;

    $hasValidUrl = $credentialUrl
        && filter_var($credentialUrl, FILTER_VALIDATE_URL)
        && in_array(
            strtolower(parse_url($credentialUrl, PHP_URL_SCHEME)),
            ['http', 'https'],
            true
        );
@endphp

<article {{ $attributes->class([
    'bento-cell bento-interactive group flex h-full flex-col justify-between p-6',
]) }}>

    <div>

        <div class="mb-6 flex items-center justify-between border-b border-[var(--portfolio-border)] pb-4">
            <span class="inline-flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-widest text-[var(--accent)]">
                <i data-lucide="award" class="h-4 w-4" aria-hidden="true"></i>
                {{ __('Certificate') }}
            </span>
            @if ($certificate->issue_date)
                <span class="font-mono text-[11px] text-[var(--portfolio-muted)]">
                    {{ $certificate->issue_date->translatedFormat('M Y') }}
                </span>
            @endif
        </div>

        <h3 class="font-display text-xl font-bold leading-snug tracking-tight text-[var(--portfolio-text)]">
            {{ $certificate->title }}
        </h3>

        <p class="mt-2 text-sm font-medium text-[var(--portfolio-muted)]">
            {{ $certificate->issuer }}
        </p>

        @if ($certificate->credential_id)
            <div class="mt-5 border-s-2 border-[var(--accent)] ps-3">
                <p class="editorial-index text-[10px]">{{ __('Credential ID') }}</p>
                <p class="mt-0.5 break-all font-mono text-xs text-[var(--portfolio-text-secondary)]">
                    {{ $certificate->credential_id }}
                </p>
            </div>
        @endif

    </div>

    @if ($hasValidUrl)
        <div class="mt-8 border-t border-[var(--portfolio-border)] pt-4">
            <a href="{{ $credentialUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex w-full items-center justify-between font-mono text-xs
                      font-bold uppercase tracking-wider text-[var(--portfolio-text)]
                      transition group-hover:text-[var(--accent)]">
                <span>{{ __('View Credential') }}</span>
                <i data-lucide="arrow-up-right" class="h-4 w-4 rtl:-scale-x-100" aria-hidden="true"></i>
            </a>
        </div>
    @endif

</article>
