<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<meta name="csrf-token"
      content="{{ csrf_token() }}">

<meta name="description"
      content="@yield('meta-description', __('Osama Mohammed Naji Sharyan | Portfolio'))">

<title>@yield('title', __('Osama Mohammed Naji Sharyan | Portfolio'))</title>

<link rel="icon"
      href="{{ asset('favicon.svg') }}"
      type="image/svg+xml">
<link rel="alternate icon"
      href="{{ asset('favicon.ico') }}"
      type="image/x-icon">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
      rel="stylesheet">

@if (request()->routeIs(
    'portfolio.index',
    'portfolio.projects.show'
))

    @include('partials.portfolio.seo')

@else

    <meta name="robots"
          content="noindex, nofollow">

@endif

@vite([
    'resources/css/app.css',
    'resources/js/app.js'
])
