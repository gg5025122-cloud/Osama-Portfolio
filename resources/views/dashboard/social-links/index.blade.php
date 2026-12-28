@extends('layouts.dashboard')

@section('title', __('Social Links'))
@section('page-title', __('Social Link Management'))
@section('page-subtitle', __('Manage social and professional profiles'))

@section('content')

    <div class="space-y-5">

        <header class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                    {{ __('Social Links') }}
                </h1>

                <p class="mt-1 text-sm text-[var(--dash-muted)]">
                    {{ __('Manage your social and professional profiles.') }}
                </p>
            </div>

            <a href="{{ route('dashboard.social-links.create') }}"
               class="inline-flex items-center gap-2 rounded-sm
                      bg-[#d9411e] px-4 py-3 text-sm font-semibold
                      text-white hover:bg-[#b83315]">

                <i data-lucide="plus" class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('New Social Link') }}

            </a>

        </header>

        @if (session('success'))
            <x-ui.alert type="success">
                {{ __(session('success')) }}
            </x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert type="danger">
                {{ __(session('error')) }}
            </x-ui.alert>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <x-dashboard.stat-card
                :label="__('Total Social Links')"
                :value="$socialLinks->total()"
                icon="link"
                color="indigo"
            />

        </div>

        <p class="text-sm text-[var(--dash-muted)]">
            {{ __('Showing :count of :total social links', ['count' => $socialLinks->count(), 'total' => $socialLinks->total()]) }}
        </p>

        @include('dashboard.social-links.sections.table')

        {{ $socialLinks->links() }}

    </div>

@endsection
