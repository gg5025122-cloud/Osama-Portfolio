<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
    data-theme="dark"
    data-theme-preference="dark"
>

    <head>

        {{-- Initialize theme before loading styles --}}
        <script>
            (() => {
                const root = document.documentElement;

                let preference = 'dark';

                try {
                    const saved = localStorage.getItem(
                        'portfolio-theme'
                    );

                    if (['light', 'dark', 'system'].includes(saved)) {
                        preference = saved;
                    }
                } catch (error) {
                    // Use the default theme if storage is unavailable.
                }

                const resolvedTheme = preference === 'system'
                    ? (
                        window.matchMedia(
                            '(prefers-color-scheme: dark)'
                        ).matches
                            ? 'dark'
                            : 'light'
                    )
                    : preference;

                root.dataset.theme = resolvedTheme;
                root.dataset.themePreference = preference;
            })();
        </script>

        @include('partials.shared.head')

        @stack('styles')

    </head>

    <body class="@yield('body-class', 'antialiased')">

        @yield('body')

        @stack('scripts')

    </body>

</html>
