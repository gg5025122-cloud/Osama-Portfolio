@php
    $links = [
        [
            'label' => 'Live Demo',
            'url' => $project->demo_url,
            'icon' => 'external-link',
            'primary' => true,
        ],
        [
            'label' => 'Source Code',
            'url' => $project->repo_url,
            'icon' => 'code-xml',
            'primary' => false,
        ],
    ];
@endphp

<div class="bento-cell p-6 sm:p-8">

    <h2 class="editorial-index border-b border-[var(--portfolio-border)] pb-4">
        {{ __('Project Details') }}
    </h2>

    <dl class="divide-y divide-[var(--portfolio-border)]">

        @if ($project->category)
            <div class="py-4">
                <dt class="editorial-index text-[10px]">{{ __('Category') }}</dt>
                <dd class="font-display mt-1 text-base font-bold text-[var(--portfolio-text)]">
                    {{ $project->category->name }}
                </dd>
            </div>
        @endif

        @if ($project->completed_at)
            <div class="py-4">
                <dt class="editorial-index text-[10px]">{{ __('Completed At') }}</dt>
                <dd class="mt-1 font-mono text-sm font-medium text-[var(--portfolio-text)]">
                    {{ $project->completed_at->translatedFormat('F Y') }}
                </dd>
            </div>
        @endif

        @if ($project->technologies->isNotEmpty())
            <div class="py-4">
                <dt class="editorial-index mb-3 text-[10px]">{{ __('Technologies') }}</dt>
                <dd class="flex flex-wrap gap-1.5">
                    @foreach ($project->technologies as $technology)
                        <span class="border border-[var(--portfolio-border)] bg-[var(--portfolio-bg)]
                                     px-2.5 py-1 font-mono text-[11px] font-medium text-[var(--portfolio-text-secondary)]">
                            {{ $technology->name }}
                        </span>
                    @endforeach
                </dd>
            </div>
        @endif

    </dl>

    <div class="mt-6 space-y-2.5 border-t border-[var(--portfolio-border)] pt-6">
        @foreach ($links as $link)
            @if (
                $link['url'] &&
                filter_var($link['url'], FILTER_VALIDATE_URL) &&
                in_array(
                    strtolower(parse_url($link['url'], PHP_URL_SCHEME) ?? ''),
                    ['http', 'https'],
                    true
                )
            )
                <a href="{{ $link['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   @class([
                       'flex items-center justify-between px-5 py-3.5 font-mono text-xs font-bold uppercase tracking-wider',
                       'btn-vermilion' => $link['primary'],
                       'btn-monolith' => !$link['primary'],
                   ])>
                    <span>{{ __($link['label']) }}</span>
                    <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            @endif
        @endforeach
    </div>

</div>
