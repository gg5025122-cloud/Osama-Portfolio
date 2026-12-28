@extends('layouts.dashboard')

@section('title', __('Create Skill'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Skill') }}

        </h1>

        @include('dashboard.skills.sections.form', [
            'action' => route('dashboard.skills.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
