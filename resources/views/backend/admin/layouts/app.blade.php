{{--
    Admin Panel Layout
    Main layout file for admin dashboard with sidebar, topbar and content area
    Includes Vite assets, language support, and professional styling
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    {{-- Meta Tags --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6366f1">
    <meta name="description" content="{{ auto_lang('backend.admin_meta_description') }}">

    {{-- Page Title --}}
    <title>@yield('title', 'talent-Hub Admin Panel - AI Resume Builder, Job Marketplace & LMS')</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192"
        href="{{ asset('assets/images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512"
        href="{{ asset('assets/images/android-chrome-512x512.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Additional Styles --}}
    @stack('styles')

</head>
@push('styles')
    <style>
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);

        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
@endpush

<body>
    {{-- Main Layout Structure --}}
    <div class="d-flex">
        {{-- Sidebar Navigation --}}
        @include('backend.admin.layouts.partials.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-grow-1">
            {{-- Top Navigation Bar --}}
            @include('backend.admin.layouts.partials.topbar')

            {{-- Content Container --}}
            <main class="container-fluid p-4 pt-5 main-content">
                {{-- Success Alert --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif

                {{-- Error Alert --}}
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif

                {{-- Warning Alert --}}
                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="{{ auto_lang('backend.close') }}"></button>
                    </div>
                @endif

                {{-- Info Alert --}}
                @if (session('info'))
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
            appUrl: '{{ config('app.url') }}',
            locale: '{{ app()->getLocale() }}'
        };

        // user: @json(auth()->user())


        // Admin Panel Application
        const AdminApp = {
            // Initialize all components
            init() {
                this.initDataTables();
                this.initToastr();
                this.initConfirmDialogs();
                this.initTooltips();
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

                    @if (session('success'))
                        toastr.success(@json(session('success')));
                    @endif
                    @if (session('error'))
                        toastr.error(@json(session('error')));
                    @endif
                    @if (session('warning'))
                        toastr.warning(@json(session('warning')));
                    @endif
                    @if (session('info'))
                        toastr.info(@json(session('info')));
                    @endif
                }
            },

            // Confirmation dialogs with SweetAlert2
            initConfirmDialogs() {
                if (typeof $ === 'undefined') return;
                $(document).on('click', '[data-confirm]', function(e) {
                    e.preventDefault();
                    const element = $(this);
                    const message = element.data('confirm') || '{{ auto_lang('backend.are_you_sure') }}';
                    const title = element.data('title') || '{{ auto_lang('backend.confirm_action') }}';
                    const confirmText = element.data('confirm-text') ||
                        '{{ auto_lang('backend.yes_proceed') }}';
                    const cancelText = element.data('cancel-text') ||
                        '{{ auto_lang('backend.cancel_action') }}';

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: title,
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: confirmText,
                            cancelButtonText: cancelText,
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                if (element.is('form')) {
                                    element.submit();
                                } else if (element.attr('href')) {
                                    window.location.href = element.attr('href');
                                } else if (element.data('action')) {
                                    eval(element.data('action'));
                                }
                            }
                        });
                    }
                });
            },

            // Bootstrap tooltips initialization
            initTooltips() {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            },

            // Global AJAX error handling
            handleAjaxErrors() {
                if (typeof $ === 'undefined') return;
                $(document).ajaxError(function(event, xhr, settings, thrownError) {
                    if (xhr.status === 419) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error('{{ auto_lang('backend.session_expired') }}');
                        }
                    } else if (xhr.status === 403) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error('{{ auto_lang('backend.access_denied') }}');
                        }
                    } else if (xhr.status >= 500) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error('{{ auto_lang('backend.server_error') }}');
                        }
                    }
                });
            }
        };

        // Initialize application when DOM and assets are ready
        function initializeAdminApp() {
            if (typeof $ === 'undefined') {
                setTimeout(initializeAdminApp, 100);
                return;
            }
            AdminApp.init();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeAdminApp);
        } else {
            initializeAdminApp();
        }

        // Mobile sidebar toggle function
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
    </script>

    {{-- Additional Page Scripts --}}
    @stack('scripts')
</body>

</html>
