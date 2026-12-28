@extends('layouts.dashboard')

@section('title', __('Messages'))
@section('page-title', __('Message Management'))
@section('page-subtitle', __('Manage portfolio communications'))

@section('content')

    <div class="space-y-5">

        <header>

            <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                {{ __('Messages') }}
            </h1>

            <p class="mt-1 text-sm text-[var(--dash-muted)]">
                {{ __('Manage incoming messages from your portfolio.') }}
            </p>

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

        {{-- Message Statistics --}}
        <div class="grid gap-4 sm:grid-cols-2
                    lg:grid-cols-3 2xl:grid-cols-6">

            <x-dashboard.stat-card
                :label="__('Total Messages')"
                :value="$stats['total']"
                icon="mail"
                color="indigo"
            />

            <x-dashboard.stat-card
                :label="__('New Messages')"
                :value="$stats['new']"
                icon="mail"
                color="green"
            />

            <x-dashboard.stat-card
                :label="__('Read Messages')"
                :value="$stats['read']"
                icon="eye"
                color="blue"
            />

            <x-dashboard.stat-card
                :label="__('In Progress')"
                :value="$stats['in_progress']"
                icon="circle-alert"
                color="amber"
            />

            <x-dashboard.stat-card
                :label="__('Replied')"
                :value="$stats['replied']"
                icon="circle-check"
                color="green"
            />

            <x-dashboard.stat-card
                :label="__('Archived')"
                :value="$stats['archived']"
                icon="layers"
                color="violet"
            />

        </div>

        {{-- Message Filters --}}
        @include('dashboard.messages.sections.filters')

        <p class="text-sm text-[var(--dash-muted)]">

            {{ __('Showing :count of :total matching messages', ['count' => $messages->count(), 'total' => $messages->total()]) }}

        </p>

        {{-- Messages Table --}}
        @include('dashboard.messages.sections.table')

        {{ $messages->links() }}

    </div>

@endsection
