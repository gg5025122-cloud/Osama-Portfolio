@extends('layouts.dashboard')

@section('title', __('Edit Technology'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit Technology') }}

        </h1>

        @include('dashboard.technologies.sections.form', [
            'action' => route(
                'dashboard.technologies.update',
                $technology
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
