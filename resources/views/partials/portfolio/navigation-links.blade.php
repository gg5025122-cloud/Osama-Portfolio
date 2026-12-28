@php
    $navigationLinks = [
        [
            'index' => '01',
            'label' => 'Home',
            'section' => 'hero',
            'visible' => true,
        ],
        [
            'index' => '02',
            'label' => 'About',
            'section' => 'about',
            'visible' => isset($profile),
        ],
        [
            'index' => '03',
            'label' => 'Services',
            'section' => 'services',
            'visible' => true,
        ],
        [
            'index' => '04',
            'label' => 'Skills',
            'section' => 'skills',
            'visible' =>
                ($skills ?? collect())->isNotEmpty() ||
                ($technologies ?? collect())->isNotEmpty(),
        ],
        [
            'index' => '05',
            'label' => 'Projects',
            'section' => 'projects',
            'visible' => ($projects ?? collect())->isNotEmpty(),
        ],
        [
            'index' => '06',
            'label' => 'Experience',
            'section' => 'career',
            'visible' =>
                ($experiences ?? collect())->isNotEmpty() ||
                ($educations ?? collect())->isNotEmpty(),
        ],
        [
            'index' => '07',
            'label' => 'Certificates',
            'section' => 'certificates',
            'visible' => ($certificates ?? collect())->isNotEmpty(),
        ],
        [
            'index' => '08',
            'label' => 'Contact',
            'section' => 'contact',
            'visible' => true,
        ],
    ];
@endphp

@foreach ($navigationLinks as $item)

    @if ($item['visible'])

        <a href="{{ route('portfolio.index') . '#' . $item['section'] }}"
           class="group relative inline-flex items-center gap-1.5 whitespace-nowrap
                  py-2 text-xs font-medium tracking-wider uppercase
                  text-[var(--portfolio-muted)] transition-colors
                  hover:text-[var(--accent)]
                  lg:py-4">

            <span class="font-mono text-[10px] opacity-55 transition-opacity group-hover:opacity-100">
                {{ $item['index'] }}
            </span>

            <span>{{ __($item['label']) }}</span>

        </a>

    @endif

@endforeach
