@extends('layouts.portfolio')

@section(
    'title',
    $settings->get('site_title')
        ? __($settings->get('site_title'))
        : __('Osama Mohammed Naji Sharyan | Portfolio')
)

@section(
    'meta-description',
    \Illuminate\Support\Str::limit(
        strip_tags(
            $settings->get('site_description')
                ? __($settings->get('site_description'))
                : __('Personal portfolio and professional projects.')
        ),
        160
    )
)

@section('content')

    @include('portfolio.sections.hero')

    @include('portfolio.sections.about')

    @include('portfolio.sections.services')

    @include('portfolio.sections.skills')

    @include('portfolio.sections.projects')

    @include('portfolio.sections.career')

    @include('portfolio.sections.certificates')

    @include('portfolio.sections.contact')

@endsection
