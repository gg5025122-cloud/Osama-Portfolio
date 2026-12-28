@extends('layouts.dashboard')

@section('title', __('Settings'))

@section('content')

    <div class="space-y-6">

        <div>

            <h1 class="text-2xl font-bold text-[var(--dash-text)]">

                {{ __('Settings') }}

            </h1>

            <p class="mt-1 text-sm text-[var(--dash-muted)]">

                {{ __('Manage your portfolio website settings.') }}

            </p>

        </div>

        @if (session('success'))

            <x-ui.alert type="success">{{ __(session('success')) }}</x-ui.alert>

        @endif

        <form method="POST"
              action="{{ route('dashboard.settings.update') }}"
              class="space-y-6">

            @csrf
            @method('PUT')

            @include('dashboard.settings.sections.general')

            @include('dashboard.settings.sections.contact')

            @include('dashboard.settings.sections.footer')

            <div class="flex justify-end">

                <button type="submit"
                        class="inline-flex items-center gap-2
                               rounded-sm bg-[#d9411e] px-6 py-3
                               text-sm font-semibold text-white
                               transition hover:bg-[#b83315]">

                    <i data-lucide="save"
                       class="h-4 w-4"
                       aria-hidden="true"></i>

                    {{ __('Save Settings') }}

                </button>

            </div>

        </form>

    </div>

@endsection
