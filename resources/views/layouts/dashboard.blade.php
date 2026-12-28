@extends('layouts.master')

@section('body-class', 'min-h-screen antialiased')

@section('body')

    <div id="dashboard-shell"
         data-dashboard-theme="dark"
         class="dashboard-shell min-h-screen">

        <script>
            document.getElementById(
                'dashboard-shell'
            ).dataset.dashboardTheme =
                document.documentElement.dataset.theme;
        </script>

        {{-- Skip Navigation --}}
        <a href="#main-content"
           class="sr-only focus:not-sr-only
                  focus:fixed focus:start-4
                  focus:top-4 focus:z-[100]
                  focus:rounded-sm focus:bg-indigo-600
                  focus:px-4 focus:py-3
                  focus:text-white">

            {{ __('Skip to content') }}

        </a>

        {{-- Mobile Navigation --}}
        @include('partials.dashboard.mobile-sidebar')

        <div class="flex min-h-screen">

            {{-- Desktop Sidebar --}}
            @include('partials.dashboard.sidebar')

            {{-- Main Wrapper --}}
            <div class="flex min-w-0 flex-1 flex-col">

                {{-- Header --}}
                @include('partials.dashboard.header')

                {{-- Main Content --}}
                <main id="main-content"
                      tabindex="-1"
                      class="dashboard-content min-w-0 flex-1">

                    @yield('content')

                </main>

                {{-- Footer --}}
                <div class="dashboard-footer">

                    @include('partials.dashboard.footer')

                </div>

            </div>

        </div>

    </div>

@endsection
