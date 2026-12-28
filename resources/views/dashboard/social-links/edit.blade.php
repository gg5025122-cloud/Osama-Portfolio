@extends('layouts.dashboard')

@section('title', __('Edit Social Link'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit Social Link') }}

        </h1>

        @include('dashboard.social-links.sections.form', [
            'action' => route(
                'dashboard.social-links.update',
                $socialLink
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
