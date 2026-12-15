<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <script>document.documentElement.classList.add('js');</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        // A page may name itself with @section('title') / @section('meta_description').
        // Those sections arrive already escaped, so the defaults are escaped here to match.
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle !== ''
            ? $pageTitle.' | '.e(config('app.name', 'Orhues'))
            : e(setting('seo.default_title', config('app.name', 'Orhues')));
        $pageDescription = trim($__env->yieldContent('meta_description'))
            ?: e(setting('seo.default_description', ''));
        // A page may supply its own share image with @section('og_image');
        // a blog post uses it so each article previews as itself.
        $pageOgImage = trim($__env->yieldContent('og_image'))
            ?: setting_image('seo.og_image_path');
    @endphp
    <title>{!! $fullTitle !!}</title>
    <meta name="description" content="{!! $pageDescription !!}">
    <meta property="og:title" content="{!! $fullTitle !!}">
    <meta property="og:description" content="{!! $pageDescription !!}">
    <meta property="og:image" content="{{ $pageOgImage }}"
>

    <link rel="icon" href="{{ brand_favicon() }}">

    @php($heroPreload = isset($hero) ? $hero?->background_image_url : null)
    @if($heroPreload)
        <link rel="preload" as="image" href="{{ $heroPreload }}" fetchpriority="high">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,300;0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,300;1,6..72,400;1,6..72,500&family=Inter:wght@400;500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head-scripts')
</head>
<body class="site bg-background text-on-surface font-body-lg overflow-x-hidden selection:bg-primary-container selection:text-on-primary-container">

    <x-nav />

    @yield('content')

    <x-footer />

    <x-whatsapp-float />

    @include('partials.shop-cart')

    @include('partials.class-enquiry')

    @include('partials.class-callback')

    {{-- Paid one-to-one call with the CEO, opened from the Training page cards. --}}
    @include('partials.ceo-call')

    @stack('scripts')
</body>
</html>
