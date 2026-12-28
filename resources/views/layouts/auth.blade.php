@extends('layouts.master')

@section('body-class', 'auth-page min-h-screen antialiased')

@section('body')

    <div class="auth-shell grid min-h-screen lg:grid-cols-2">

        {{-- Brand Section --}}
        @include('partials.auth.brand')

        {{-- Authentication Section --}}
        <div class="auth-form-panel flex min-h-screen flex-col">

            {{-- Application Preferences --}}
            <header class="flex items-center justify-end gap-3
                           px-6 py-5">

                {{-- Theme Switcher --}}
                <label for="auth-theme-select"
                       class="sr-only">

                    {{ __('Color Theme') }}

                </label>

                <select id="auth-theme-select"
                        data-theme-control
                        title="{{ __('Color Theme') }}"
                        class="auth-theme-control">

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

                {{-- Language Switcher --}}
                @include('partials.shared.language-switcher')

            </header>

            {{-- Authentication Form --}}
            <main id="main-content"
                  class="flex flex-1 items-center
                         justify-center px-6 py-12">

                <div class="w-full max-w-md">

                    @yield('content')

                </div>

            </main>

            {{-- Authentication Footer --}}
            @include('partials.auth.footer')

        </div>

    </div>

@endsection
