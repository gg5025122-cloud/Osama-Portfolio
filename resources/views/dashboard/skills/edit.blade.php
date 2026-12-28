@extends('layouts.dashboard')

@section('title', __('Edit Skill'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit Skill') }}

        </h1>

        @include('dashboard.skills.sections.form', [
            'action' => route(
                'dashboard.skills.update',
                $skill
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
