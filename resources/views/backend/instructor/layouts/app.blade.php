{{--
    Instructor Panel Layout
    Main layout file for instructor dashboard with course management features
    Includes Vite assets, language support, and professional styling
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- Meta Tags --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ auto_lang('backend.instructor_meta_description') }}">

    {{-- Page Title --}}
    <title>@yield('title', 'talent-Hub Instructor Panel - AI Resume Builder, Job Marketplace & LMS')</title>
    
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/android-chrome-512x512.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- jQuery - Required for DataTables and other plugins --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Additional Styles --}}
    @stack('styles')
</head>

<body>
    {{-- Main Layout Structure --}}
    <div class="d-flex">
        {{-- Sidebar Navigation --}}
        @include('backend.instructor.layouts.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-grow-1">
            {{-- Top Navigation Bar --}}
            @include('backend.instructor.layouts.partials.topbar')

            {{-- Content Container --}}
            <main class="container-fluid p-4" style="max-width: 100dvw;">
                {{-- Success Alert --}}
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
                @endif

                {{-- Error Alert --}}
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
                @endif

                {{-- Warning Alert --}}
                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
                @endif

                {{-- Info Alert --}}
                @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
                @endif

                {{-- Page Content --}}
                @yield('content')
            </main>
        </div>
    </div>

    {{-- JavaScript Configuration --}}
    <script>
    // Laravel Global Configuration
    window.Laravel = {
        csrfToken: '{{ csrf_token() }}',
            user: @json(auth()->user()),
        appUrl: '{{ config("app.url") }}',
        locale: '{{ app()->getLocale() }}'
    };

    // Instructor Panel Application
    const InstructorApp = {
        // Initialize all components
        init() {
            this.initDataTables();
            this.initToastr();
            this.initConfirmDialogs();
            this.handleAjaxErrors();
        },

        // DataTables initialization with language support
        initDataTables() {
            if (typeof $ !== 'undefined' && typeof $.fn.dataTable !== 'undefined') {
                $('.datatable').DataTable({
                    responsive: true,
                    pageLength: 25,
                    language: {
                        search: "{{ auto_lang('backend.search') }}:",
                        lengthMenu: "{{ auto_lang('backend.show_entries') }}",
                        info: "{{ auto_lang('backend.showing_entries') }}",
                        emptyTable: "{{ auto_lang('backend.no_data') }}",
                        paginate: {
                            first: "{{ auto_lang('backend.first') }}",
                            last: "{{ auto_lang('backend.last') }}",
                            next: "{{ auto_lang('backend.next') }}",
                            previous: "{{ auto_lang('backend.previous') }}"
                        }
                    }
                });
            }
        },

        // Toastr notifications configuration
        initToastr() {
            if (typeof toastr !== 'undefined') {
                toastr.options = {
                    closeButton: true,
                    progressBar: true,
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                };
            }
        },

        // Confirmation dialogs
        initConfirmDialogs() {
            if (typeof $ === 'undefined') return;
            $(document).on('click', '[data-confirm]', function(e) {
                e.preventDefault();
                const element = $(this);
                const message = element.data('confirm') || '{{ auto_lang("backend.are_you_sure") }}';

                if (confirm(message)) {
                    if (element.is('form')) {
                        element.submit();
                    } else if (element.attr('href')) {
                        window.location.href = element.attr('href');
                    }
                }
            });
        },

        // Global AJAX error handling
        handleAjaxErrors() {
            if (typeof $ === 'undefined') return;
            $(document).ajaxError(function(event, xhr, settings, thrownError) {
                if (xhr.status === 419) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('{{ auto_lang("backend.session_expired") }}');
                    }
                } else if (xhr.status === 403) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('{{ auto_lang("backend.access_denied") }}');
                    }
                } else if (xhr.status >= 500) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('{{ auto_lang("backend.server_error") }}');
                    }
                }
            });
        }
    };

    // Initialize application when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        InstructorApp.init();
    });
    </script>

    {{-- Additional Page Scripts --}}
    @stack('scripts')
</body>

</html>