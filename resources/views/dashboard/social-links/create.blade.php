@extends('layouts.dashboard')

@section('title', __('Create Social Link'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Create Social Link') }}

        </h1>

        @include('dashboard.social-links.sections.form', [
            'action' => route('dashboard.social-links.store'),
            'method' => 'POST',
        ])

    </div>

@endsection
