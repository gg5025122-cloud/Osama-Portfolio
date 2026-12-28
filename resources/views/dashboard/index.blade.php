@extends('layouts.dashboard')

@section('title', __('Dashboard') . ' | ' . __('Osama Mohammed Naji Sharyan'))

@section('page-title', 'Overview')

@section('page-subtitle', 'Portfolio Management')

@section('content')

    <div class="space-y-5">

        @include('dashboard.sections.welcome')

        @include('dashboard.sections.statistics')

        @include('dashboard.sections.analytics')

        @include('dashboard.sections.recent-projects')

    </div>

@endsection
