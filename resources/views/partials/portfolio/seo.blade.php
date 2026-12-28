@php
    $canonicalUrl = url()->current();

    $socialImage = null;

    if (isset($project) && $project->thumbnail) {

        $socialImage = $project->thumbnail;

    } elseif (isset($profile) && $profile->avatar) {

        $socialImage = $profile->avatar;

    }
@endphp

{{-- Search Engine Indexing --}}
@if (app()->environment('production'))

    <meta name="robots"
          content="index, follow">

@else

    <meta name="robots"
          content="noindex, nofollow">

@endif

{{-- Canonical URL --}}
<link rel="canonical"
      href="{{ $canonicalUrl }}">

{{-- Open Graph --}}
<meta property="og:type"
      content="website">

<meta property="og:title"
      content="@yield('title', __('Osama Mohammed Naji Sharyan | Portfolio'))">

<meta property="og:description"
      content="@yield('meta-description', __('Personal Portfolio'))">

<meta property="og:url"
      content="{{ $canonicalUrl }}">

<meta property="og:site_name"
      content="{{ $settings->get('site_title') ? __($settings->get('site_title')) : __('Osama Mohammed Naji Sharyan | Portfolio') }}">

{{-- Social Sharing Image --}}
@if (
    $socialImage &&
    \Illuminate\Support\Facades\Storage::disk('public')
        ->exists($socialImage)
)

    <meta property="og:image"
          content="{{ asset('storage/' . $socialImage) }}">

    <meta name="twitter:card"
          content="summary_large_image">

    <meta name="twitter:image"
          content="{{ asset('storage/' . $socialImage) }}">

@else

    <meta name="twitter:card"
          content="summary">

@endif

<meta name="twitter:title"
      content="@yield('title', __('Osama Mohammed Naji Sharyan | Portfolio'))">

<meta name="twitter:description"
      content="@yield('meta-description', __('Personal Portfolio'))">
