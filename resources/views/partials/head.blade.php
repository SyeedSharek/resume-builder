<!-- Essential Meta Tags: Character encoding, viewport for responsive design, IE compatibility -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Page Title: Most important SEO element, appears in search results and browser tabs -->
<title>@yield('title', 'talent-Hub - AI Resume Builder, Job Marketplace & LMS')</title>

<!-- Core SEO Meta Tags: Help search engines understand page content and indexing preferences -->
<meta name="description" content="@yield('description', 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI - Create professional resumes in minutes with AI assistance. Explore job opportunities and enhance your skills with our integrated learning management system.')">
<meta name="keywords" content="@yield('keywords', 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI, resume builder, hiring process, recruitment, artificial intelligence, job application')">
<meta name="author" content="@yield('author', 'Talent-Hub Team')">
<meta name="robots" content="@yield('robots', 'index, follow')">

<!-- Canonical URL: Prevents duplicate content issues, tells search engines the preferred URL -->
<link rel="canonical" href="@yield('canonical', url()->current())" />

<!-- Open Graph Meta Tags: Controls how content appears when shared on Facebook, LinkedIn, etc. -->
<meta property="og:title" content="@yield('og_title', 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI')" />
<meta property="og:description" content="@yield('og_description', 'Create stunning CVs in minutes with AI assistance and streamline your hiring process with intelligent automation.')" />
<meta property="og:image" content="@yield('og_image', asset('assets/images/og-image.png'))" />
<meta property="og:image:alt" content="@yield('og_image_alt', 'Talent-Hub Platform Preview')" />
<meta property="og:url" content="@yield('og_url', url()->current())" />
<meta property="og:type" content="@yield('og_type', 'website')" />
<meta property="og:site_name" content="@yield('og_site_name', 'Talent-Hub')" />
<meta property="og:locale" content="@yield('og_locale', 'en_US')" />

<!-- Twitter Card Meta Tags: Optimizes content appearance when shared on Twitter/X platform -->
<meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
<meta name="twitter:title" content="@yield('twitter_title', 'Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI')">
<meta name="twitter:description" content="@yield('twitter_description', 'Create stunning CVs in minutes with AI assistance and streamline your hiring process.')">
<meta name="twitter:image" content="@yield('twitter_image', asset('assets/images/twitter-card.png'))">
<meta name="twitter:creator" content="@yield('twitter_creator', '@aicvmaker')">

<!-- Mobile & PWA Optimization: Enhances mobile experience and app-like behavior -->
<meta name="theme-color" content="@yield('theme_color', '#4285f4')">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

<!-- Favicon & Icons: Brand recognition across browsers, bookmarks, and mobile home screens -->
<link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('assets/images/site.webmanifest') }}">
<!-- Additional icons for Android and SVG logo -->
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-chrome-192x192.png') }}">
<link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/android-chrome-512x512.png') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo.svg') }}">

<!-- Custom Head Content: Additional meta tags, structured data, or third-party scripts -->
@stack('head')
@yield('head')

<!-- Core Assets: CSS and JavaScript bundles optimized by Vite for performance -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- public\assets\css\custom\customer.css --}}
<link href="{{ asset('assets/css/custom/customer.css') }}" rel="stylesheet">

<!-- Page-Specific Styles: Custom CSS for individual pages or components -->
@yield('styles')
@stack('styles')

<style>
    .nav-pills .nav-link.active,
    .nav-pills .show>.nav-link {
        color: var(--primary-color) !important;
        background: transparent !important;
    }

    .nav-pills .nav-link,
    .nav-pills .show>.nav-link {
        color: #000 !important;
        background: transparent !important;
    }
</style>
