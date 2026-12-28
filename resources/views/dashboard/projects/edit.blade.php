@extends('layouts.dashboard')

@section('title', __('Edit project'))

@section('content')

    <div class="space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit project') }}

        </h1>

        @include('dashboard.projects.sections.form', [
            'action' => route(
                'dashboard.projects.update',
                $project
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
