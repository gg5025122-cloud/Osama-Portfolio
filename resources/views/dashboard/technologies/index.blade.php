@extends('layouts.dashboard')

@section('title', __('Technologies'))
@section('page-title', __('Technology Management'))
@section('page-subtitle', __('Manage project technologies'))

@section('content')

    <div class="space-y-5">

        <header class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                    {{ __('Technologies') }}
                </h1>

                <p class="mt-1 text-sm text-[var(--dash-muted)]">
                    {{ __('Manage the technologies used in your projects.') }}
                </p>

            </div>

            <a href="{{ route('dashboard.technologies.create') }}"
               class="inline-flex items-center gap-2 rounded-sm
                      bg-[#d9411e] px-4 py-3 text-sm
                      font-semibold text-white hover:bg-[#b83315]">

                <i data-lucide="plus" class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('New Technology') }}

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
                :label="__('Total Technologies')"
                :value="$technologies->total()"
                icon="cpu"
                color="indigo"
            />

        </div>

        <p class="text-sm text-[var(--dash-muted)]">
            {{ __('Showing :count of :total technologies', ['count' => $technologies->count(), 'total' => $technologies->total()]) }}
        </p>

        @include('dashboard.technologies.sections.table')

        {{ $technologies->links() }}

    </div>

@endsection
