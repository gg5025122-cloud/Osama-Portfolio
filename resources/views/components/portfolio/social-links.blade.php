@props([
    'links',
    'compact' => false,
])

@php
    $allowedIcons = [
        'globe',
        'link',
        'mail',
        'code-xml',
        'briefcase-business',
        'user-round',
        'external-link',
    ];

    $platformIcons = [
        'github' => 'code-xml',
        'gitlab' => 'code-xml',
        'linkedin' => 'briefcase-business',
        'website' => 'globe',
        'email' => 'mail',
    ];

    $validLinks = collect($links)
        ->filter(function ($link) {
            return is_string($link->url)
                && filter_var($link->url, FILTER_VALIDATE_URL)
                && in_array(
                    strtolower(parse_url($link->url, PHP_URL_SCHEME)),
                    ['http', 'https'],
                    true
                );
        })
        ->sortBy('sort_order');
@endphp

@if ($validLinks->isNotEmpty())

    <ul {{ $attributes->class(['flex flex-wrap items-center gap-2']) }}>

        @foreach ($validLinks as $link)

            @php
                $platform = strtolower(trim($link->platform));

                $icon = in_array($link->icon, $allowedIcons, true)
                    ? $link->icon
                    : ($platformIcons[$platform] ?? 'link');
            @endphp

            <li>
                <a href="{{ $link->url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ __(':platform (opens in a new tab)', ['platform' => $link->platform]) }}"
                   title="{{ $link->platform }}"
                   @class([
                       'inline-flex items-center justify-center gap-2',
                       'border border-[var(--portfolio-border-strong)]',
                       'bg-transparent text-[var(--portfolio-text-secondary)]',
                       'transition hover:border-[var(--accent)] hover:bg-[var(--accent)] hover:text-white',
                       'h-10 w-10' => $compact,
                       'px-3.5 py-2 text-xs font-mono uppercase tracking-wider' => !$compact,
                   ])>

                    <i data-lucide="{{ $icon }}" class="h-4 w-4" aria-hidden="true"></i>

                    @unless ($compact)
                        <span>{{ $link->platform }}</span>
                    @endunless

                </a>
            </li>

        @endforeach

    </ul>

@endif
