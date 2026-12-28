@extends('layouts.dashboard')

@section('title', __('Edit Profile'))

@section('content')

    <div class="space-y-6">

        <header>

            <h1 class="text-2xl font-bold text-[var(--dash-text)]">
                {{ __('Edit Profile') }}
            </h1>

            <p class="mt-1 text-sm text-[var(--dash-muted)]">
                {{ __('Manage your personal and professional information.') }}
            </p>

        </header>

        @if (session('success'))

            <x-ui.alert type="success">{{ __(session('success')) }}</x-ui.alert>

        @endif

        @if (session('password_success'))

            <x-ui.alert type="success">{{ __(session('password_success')) }}</x-ui.alert>

        @endif

        <form action="{{ route('dashboard.profile.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6
                        xl:grid-cols-3">

                <div class="xl:col-span-1">

                    @include('dashboard.profile.sections.media')

                </div>

                <div class="xl:col-span-2">

                    @include('dashboard.profile.sections.personal-information')

                </div>

            </div>

            <div class="flex justify-end">

                <button type="submit"
                        class="rounded-sm bg-[#d9411e]
                               px-6 py-3 text-sm font-semibold
                               text-white transition-colors
                               hover:bg-[#b83315]">

                    {{ __('Save Changes') }}

                </button>

            </div>

        </form>

        @include('dashboard.profile.sections.password')

    </div>

@endsection
