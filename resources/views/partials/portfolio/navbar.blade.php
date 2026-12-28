<header id="portfolio-header"
        class="portfolio-header-glass sticky top-0 z-50 transition-colors duration-200">

    <div class="mx-auto flex min-h-16 max-w-[1440px]
                flex-wrap items-center justify-between
                gap-4 px-5 py-3 sm:px-8 lg:px-12">

        {{-- Brand Wordmark (Swiss Masthead) --}}
        @php
            $navOwnerName = $owner?->name ?? 'Osama Mohammed Naji Sharyan';
            $isDefaultOwner = $navOwnerName === 'Osama Mohammed Naji Sharyan';
            $shortBrand = $isDefaultOwner
                ? (app()->getLocale() === 'ar' ? 'أسامة شريان' : 'OSAMA SHARYAN')
                : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::before($navOwnerName, ' '));
        @endphp
        <a href="{{ route('portfolio.index') }}"
           class="group inline-flex shrink-0 items-center gap-2.5 whitespace-nowrap">

            <span class="h-2.5 w-2.5 shrink-0 bg-[var(--accent)]
                         transition-transform duration-200 group-hover:rotate-45"
                  aria-hidden="true"></span>

            <span class="font-display text-sm font-bold tracking-[0.12em]
                         text-[var(--portfolio-text)] sm:text-[15px]">
                {{ $shortBrand }}
            </span>

            <span class="hidden font-mono text-[10px] tracking-widest
                         text-[var(--portfolio-muted)] sm:inline">
                / {{ date('Y') }}
            </span>

        </a>

        {{-- Header Controls --}}
        <div class="ms-auto flex items-center gap-2 lg:order-3 lg:ms-0">

            {{-- Theme Switcher --}}
            <div>
                <label for="portfolio-theme-select" class="sr-only">
                    {{ __('Color Theme') }}
                </label>

                <select id="portfolio-theme-select"
                        data-theme-control
                        title="{{ __('Color Theme') }}"
                        class="portfolio-theme-control max-w-28 sm:max-w-none">

                    <option value="light">
                        {{ __('Light') }}
                    </option>

                    <option value="dark">
                        {{ __('Dark') }}
                    </option>

                    <option value="system">
                        {{ __('System') }}
                    </option>

                </select>
            </div>

            {{-- Language Switcher --}}
            @include('partials.shared.language-switcher')

            {{-- Mobile Menu Button --}}
            <button type="button"
                    id="portfolio-menu-toggle"
                    aria-label="{{ __('Toggle navigation') }}"
                    aria-controls="portfolio-navigation"
                    aria-expanded="false"
                    class="hidden cursor-pointer border border-[var(--portfolio-border-strong)]
                           p-2 text-[var(--portfolio-text)] transition
                           hover:border-[var(--accent)] hover:text-[var(--accent)]
                           lg:hidden">

                <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>

            </button>

        </div>

        {{-- Minimalist Index Navigation --}}
        <nav id="portfolio-navigation"
             aria-label="{{ __('Main navigation') }}"
             class="flex w-full flex-col gap-1
                    border-t border-[var(--portfolio-border)] pt-3
                    lg:order-2 lg:w-auto lg:flex-row lg:items-center
                    lg:gap-6 lg:border-0 lg:pt-0">

            @include('partials.portfolio.navigation-links')

        </nav>

    </div>

</header>
