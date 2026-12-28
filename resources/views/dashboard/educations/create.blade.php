@extends('layouts.dashboard')

@section('title', __('Create Education'))

@section('content')

    <div class="mx-auto max-w-4xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Education') }}

        </h1>

        @include('dashboard.educations.sections.form', [
            'action' => route('dashboard.educations.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
