{{-- 
    Vendor Panel Layout
    Main layout file for vendor/recruiter dashboard with job management features
    Includes Vite assets, language support, and professional styling
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- Meta Tags --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ auto_lang('backend.vendor_meta_description') }}">
    
    {{-- Page Title --}}
    <title>@yield('title', 'talent-Hub Vendor Panel - AI Resume Builder, Job Marketplace & LMS')</title>
    
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/android-chrome-512x512.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Additional Styles --}}
    @stack('styles')
</head>
<body>
    {{-- Main Layout Structure --}}
    <div class="d-flex">
        {{-- Sidebar Navigation --}}
        @include('backend.vendor.layouts.partials.sidebar')
        
        {{-- Main Content Area --}}
        <div class="flex-grow-1">
            {{-- Top Navigation Bar --}}
            @include('backend.vendor.layouts.partials.topbar')
            
            {{-- Content Container --}}
            <main class="container-fluid p-4">
                {{-- Success Alert --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif
                
                {{-- Error Alert --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif
                
                {{-- Warning Alert --}}
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif
                
                {{-- Info Alert --}}
                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif
                
                {{-- Page Content --}}
                @yield('content')
            </main>
        </div>
    </div>
    
    {{-- JavaScript Configuration --}}

    
    {{-- Additional Page Scripts --}}
    @stack('scripts')
</body>
</html>