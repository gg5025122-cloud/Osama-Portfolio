@extends('layouts.dashboard')

@section('title', __('Create Project'))

@section('content')

    <div class="space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Project') }}

        </h1>

        @include('dashboard.projects.sections.form', [
            'action' => route('dashboard.projects.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
