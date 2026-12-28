@extends('layouts.dashboard')

@section('title', __('Projects'))

@section('page-title', __('Project Management'))

@section('page-subtitle', __('Manage portfolio projects'))

@section('content')

    <div class="space-y-5">

        {{-- Page Heading --}}
        <header class="flex flex-wrap
                       items-center justify-between gap-4">

            <div>

                <h2 class="text-2xl font-bold
                           text-[var(--dash-text)]">

                    {{ __('Projects') }}

                </h2>

                <p class="mt-1 text-sm
                          text-[var(--dash-muted)]">

                    {{ __('Manage and organize your portfolio projects.') }}

                </p>

            </div>

            <a href="{{ route('dashboard.projects.create') }}"
               class="inline-flex items-center gap-2
                      rounded-sm bg-[#d9411e]
                      px-4 py-3 text-sm font-semibold
                      text-white hover:bg-[#b83315]">

                <i data-lucide="plus"
                   class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('New Project') }}

            </a>

        </header>

        {{-- Messages --}}
        @if (session('success'))

            <x-ui.alert type="success">

                {{ session('success') }}

            </x-ui.alert>

        @endif

        {{-- Project Statistics --}}
        <div class="grid gap-4 sm:grid-cols-3">

            <x-dashboard.stat-card
                :label="__('Total Projects')"
                :value="$stats['total']"
                icon="folder-kanban"
                color="green"
            />

            <x-dashboard.stat-card
                :label="__('Featured Projects')"
                :value="$stats['featured']"
                icon="award"
                color="amber"
            />

            <x-dashboard.stat-card
                :label="__('Project Images')"
                :value="$stats['images']"
                icon="image"
                color="indigo"
            />

        </div>

        {{-- Search and Filters --}}
        <section class="dashboard-panel p-5">

            <form method="GET"
                  action="{{ route('dashboard.projects.index') }}"
                  class="grid items-end gap-4
                         md:grid-cols-2 xl:grid-cols-4">

                <x-forms.input
                    name="q"
                    :label="__('Search Projects')"
                    type="search"
                    :value="$filters['q'] ?? ''"
                    :placeholder="__('Search by title or summary...')"
                    maxlength="100"
                />

                <x-forms.select
                    name="category_id"
                    :label="__('Category')"
                    :placeholder="__('All Categories')"
                    :options="$categories->pluck('name', 'id')->all()"
                    :value="$filters['category_id'] ?? ''"
                />

                <x-forms.select
                    name="featured"
                    :label="__('Featured Status')"
                    :placeholder="__('All Projects')"
                    :options="[
                        '1' => __('Featured'),
                        '0' => __('Standard'),
                    ]"
                    :value="$filters['featured'] ?? ''"
                />

                <div class="flex items-center gap-3">

                    <x-ui.button
                        type="submit"
                        class="flex-1">

                        {{ __('Apply Filters') }}

                    </x-ui.button>

                    <a href="{{ route('dashboard.projects.index') }}"
                       class="rounded-sm border
                              border-[var(--dash-border)]
                              px-4 py-2.5 text-sm
                              text-[var(--dash-muted)]
                              hover:bg-[var(--dash-hover)]">

                        {{ __('Reset') }}

                    </a>

                </div>

            </form>

        </section>

        {{-- Results Count --}}
        <p class="text-sm text-[var(--dash-muted)]">

            {{ __('Showing :count of :total matching projects', ['count' => $projects->count(), 'total' => $projects->total()]) }}

        </p>

        {{-- Projects Table --}}
        @include('dashboard.projects.sections.table')

        {{-- Pagination --}}
        {{ $projects->links() }}

    </div>

@endsection
