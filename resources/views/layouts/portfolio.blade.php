@extends('layouts.master')

@section('body-class', 'portfolio-page min-h-screen antialiased selection:bg-indigo-500 selection:text-white')

@section('body')

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed
              focus:start-4 focus:top-4 focus:z-[100]
              focus:bg-[#d9411e] focus:px-4 focus:py-3 focus:text-white">

        {{ __('Skip to content') }}

    </a>

    <div class="flex min-h-screen flex-col">

        {{-- Swiss Masthead Navigation --}}
        @include('partials.portfolio.navbar')

        {{-- Main Content --}}
        <main id="main-content"
              tabindex="-1"
              class="min-w-0 flex-1">

            @yield('content')

        </main>

        {{-- Monumental Editorial Footer --}}
        @include('partials.portfolio.footer')

    </div>

@endsection
