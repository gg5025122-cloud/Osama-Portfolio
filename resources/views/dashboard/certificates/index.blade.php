@extends('layouts.dashboard')

@section('title', __('Certificates'))
@section('page-title', __('Certificate Management'))
@section('page-subtitle', __('Manage professional certifications'))

@section('content')

    <div class="space-y-5">

        <header class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                    {{ __('Certificates') }}
                </h1>

                <p class="mt-1 text-sm text-[var(--dash-muted)]">
                    {{ __('Manage your professional certificates and credentials.') }}
                </p>

            </div>

            <a href="{{ route('dashboard.certificates.create') }}"
               class="inline-flex items-center gap-2 rounded-sm
                      bg-[#d9411e] px-4 py-3 text-sm font-semibold
                      text-white hover:bg-[#b83315]">

                <i data-lucide="plus" class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('New Certificate') }}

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
                :label="__('Total Certificates')"
                :value="$certificates->total()"
                icon="award"
                color="amber"
            />

        </div>

        <p class="text-sm text-[var(--dash-muted)]">
            {{ __('Showing :count of :total certificates', ['count' => $certificates->count(), 'total' => $certificates->total()]) }}
        </p>

        @include('dashboard.certificates.sections.table')

        {{ $certificates->links() }}

    </div>

@endsection
