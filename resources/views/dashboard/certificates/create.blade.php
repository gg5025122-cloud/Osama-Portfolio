@extends('layouts.dashboard')

@section('title', __('Create Certificate'))

@section('content')

    <div class="mx-auto max-w-4xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Certificate') }}

        </h1>

        @include('dashboard.certificates.sections.form', [
            'action' => route('dashboard.certificates.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
