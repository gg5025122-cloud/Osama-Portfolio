@extends('layouts.dashboard')

@section('title', __('Experiences'))
@section('page-title', __('Experience Management'))
@section('page-subtitle', __('Manage professional experience'))

@section('content')

    <div class="space-y-5">

        <header class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                    {{ __('Experiences') }}
                </h1>

                <p class="mt-1 text-sm text-[var(--dash-muted)]">
                    {{ __('Manage your professional experience and career history.') }}
                </p>
            </div>

            <a href="{{ route('dashboard.experiences.create') }}"
               class="inline-flex items-center gap-2 rounded-sm
                      bg-[#d9411e] px-4 py-3 text-sm font-semibold
                      text-white hover:bg-[#b83315]">

                <i data-lucide="plus" class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('New Experience') }}

            </a>

        </header>

        @if (session('success'))
            <x-ui.alert type="success">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert type="danger">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <x-dashboard.stat-card
                :label="__('Total Experiences')"
                :value="$experiences->total()"
                icon="briefcase-business"
                color="violet"
            />

        </div>

        <p class="text-sm text-[var(--dash-muted)]">
            {{ __('Showing :count of :total experiences', ['count' => $experiences->count(), 'total' => $experiences->total()]) }}
        </p>

        @include('dashboard.experiences.sections.table')

        {{ $experiences->links() }}

    </div>

@endsection
