@extends('layouts.dashboard')

@section('title', __('Edit Category'))

@section('content')

    <div class="mx-auto max-w-3xl space-y-6">

        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--dash-text)]">

            {{ __('Edit Category') }}

        </h1>

        @include('dashboard.categories.sections.form', [
            'action' => route(
                'dashboard.categories.update',
                $category
            ),
            'method' => 'PUT',
        ])

    </div>

@endsection
