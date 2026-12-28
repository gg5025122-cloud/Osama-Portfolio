@php
    $footerOwnerName = $owner?->name ?? 'Osama Mohammed Naji Sharyan';
    $isDefaultFooterOwner = $footerOwnerName === 'Osama Mohammed Naji Sharyan';
    $footerDisplayName = ($isDefaultFooterOwner && app()->getLocale() === 'ar')
        ? 'أسامة محمد ناجي شريان'
        : $footerOwnerName;
    $rawFooterText = $settings->get('footer_text');
    $displayFooterText = $rawFooterText
        ? __($rawFooterText)
        : __('All rights reserved.');
@endphp

<footer class="border-t border-[var(--portfolio-border)] bg-[var(--portfolio-bg-alt)]">

    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">

        {{-- Monumental Wordmark Band --}}
        <div class="border-b border-[var(--portfolio-border)] py-12 sm:py-16 lg:py-20">

            <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">

                <a href="{{ route('portfolio.index') }}"
                   class="font-display block max-w-4xl text-4xl font-bold leading-[1.02] tracking-tight
                          text-[var(--portfolio-text)] transition-colors hover:text-[var(--accent)]
                          sm:text-6xl lg:text-7xl">
                    {{ $footerDisplayName }}<span class="text-[var(--accent)]">.</span>
                </a>

                @if ($settings->get('contact_email'))
                    <a href="mailto:{{ $settings->get('contact_email') }}"
                       class="group inline-flex items-center gap-3 border-b border-[var(--portfolio-border-strong)]
                              pb-2 font-mono text-sm text-[var(--portfolio-text-secondary)]
                              transition hover:border-[var(--accent)] hover:text-[var(--accent)]">
                        <span class="break-all">{{ $settings->get('contact_email') }}</span>
                        <i data-lucide="arrow-up-right"
                           class="h-4 w-4 shrink-0 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5 rtl:-scale-x-100"
                           aria-hidden="true"></i>
                    </a>
                @endif

            </div>

        </div>

        {{-- Ruled Footer Columns --}}
        <div class="grid gap-10 py-10 md:grid-cols-12">

            <div class="md:col-span-5">
                <p class="editorial-index mb-3">{{ __('Portfolio') }}</p>
                <p class="max-w-md text-sm leading-relaxed text-[var(--portfolio-muted)]">
                    {{ $settings->get('site_description')
                        ? __($settings->get('site_description'))
                        : __('Personal portfolio and professional projects.') }}
                </p>
            </div>

            <div class="md:col-span-3">
                <p class="editorial-index mb-3">{{ __('Quick Links') }}</p>
                <ul class="space-y-2.5 text-sm font-medium text-[var(--portfolio-text-secondary)]">
                    <li>
                        <a href="{{ route('portfolio.index') }}"
                           class="transition hover:text-[var(--accent)]">{{ __('Home') }}</a>
                    </li>
                    <li>
                        <a href="{{ route('portfolio.index') }}#services"
                           class="transition hover:text-[var(--accent)]">{{ __('Services') }}</a>
                    </li>
                    @if ($projects->isNotEmpty())
                        <li>
                            <a href="{{ route('portfolio.index') }}#projects"
                               class="transition hover:text-[var(--accent)]">{{ __('Projects') }}</a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('portfolio.index') }}#contact"
                           class="transition hover:text-[var(--accent)]">{{ __('Contact') }}</a>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-4">
                @if ($socialLinks->isNotEmpty())
                    <p class="editorial-index mb-3">{{ __('Connect') }}</p>
                    <x-portfolio.social-links :links="$socialLinks" :compact="true" />
                @endif
            </div>

        </div>

        {{-- Bottom Bar --}}
        <div class="flex flex-col items-center justify-between gap-4
                    border-t border-[var(--portfolio-border)] py-6 md:flex-row">

            <p class="font-mono text-xs text-[var(--portfolio-muted)]">
                &copy; {{ date('Y') }} {{ $footerDisplayName }} — {{ $displayFooterText }}
            </p>

            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('dashboard.index') }}"
                       class="inline-flex items-center gap-2 font-mono text-xs font-semibold
                              uppercase tracking-wider text-[var(--portfolio-text-secondary)]
                              transition hover:text-[var(--accent)]">
                        <i data-lucide="layout-dashboard" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        {{ __('Dashboard') }}
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 font-mono text-xs font-semibold
                          uppercase tracking-wider text-[var(--portfolio-muted)]
                          transition hover:text-[var(--accent)]">
                    <i data-lucide="lock-keyhole" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    {{ __('Admin Login') }}
                </a>
            @endauth

        </div>

    </div>

</footer>
