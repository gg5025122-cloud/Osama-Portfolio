@extends('layouts.auth')

@section('title', __('Sign In | Osama Mohammed Naji Sharyan'))

@section('meta-description', __('Sign in to the portfolio management system.'))

@section('content')

    @include('auth.sections.login-form')

@endsection
