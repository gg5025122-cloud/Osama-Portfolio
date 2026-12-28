@extends('layouts.dashboard')

@section('title', __('Project Gallery'))
@section('page-title', __('Project Gallery'))

@section('content')

    <div class="space-y-6">

        <header class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">
                    {{ __('Project Gallery') }}
                </h1>

                <p class="mt-1 text-sm text-[var(--dash-muted)]">
                    {{ $project->title }}
                </p>

            </div>

            <a href="{{ route('dashboard.projects.index') }}"
               class="inline-flex items-center gap-2 rounded-sm
                      border border-[var(--dash-border)] bg-[var(--dash-panel)]
                      px-4 py-2.5 text-sm font-semibold
                      text-[var(--dash-text)] transition
                      hover:bg-[var(--dash-hover)]">

                <i data-lucide="arrow-left" class="h-4 w-4 rtl:rotate-180" aria-hidden="true"></i>

                {{ __('Back to Projects') }}

            </a>

        </header>

        @if (session('success'))

            <x-ui.alert type="success">
                {{ session('success') }}
            </x-ui.alert>

        @endif

        @include('dashboard.projects.gallery.sections.upload')

        @include('dashboard.projects.gallery.sections.images')

    </div>

@endsection
