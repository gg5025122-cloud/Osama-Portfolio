@extends('layouts.dashboard')

@section('title', __('Create Technology'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Technology') }}

        </h1>

        @include('dashboard.technologies.sections.form', [
            'action' => route('dashboard.technologies.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
