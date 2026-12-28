@extends('layouts.dashboard')

@section('title', __('Edit Experience'))

@section('content')

    <div class="mx-auto max-w-4xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit Experience') }}

        </h1>

        @include('dashboard.experiences.sections.form', [
            'action' => route(
                'dashboard.experiences.update',
                $experience
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
