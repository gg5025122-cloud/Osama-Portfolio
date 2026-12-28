
@extends('layouts.dashboard')

@section('title', 'Components Preview')

@section('page-title', 'Components Preview')

@section('content')

    <div class="space-y-8">

        @include('previews.sections.forms')

        @include('previews.sections.ui')

        @include('previews.sections.projects')

    </div>

@endsection
