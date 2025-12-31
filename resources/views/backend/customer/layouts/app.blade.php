{{-- 
    Customer Panel Layout
    Main layout file for customer dashboard with resume builder and job application features
    Uses frontend layout components with dashboard-specific styling
--}}

{{-- Header Section --}}
@include('frontend.layout.header2')

{{-- Main Content Area --}}
<main id="main" role="main">
    {{-- Dashboard Container --}}
    <div class="dashboard-area section-padding-3">
        <div class="container-fluid p-4">
            {{-- Dashboard Navigation Menu --}}
            @include('frontend.layout.menu.dashboard-menu')
            
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
            @endif
            
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
            @endif
            
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ auto_lang('backend.close') }}"></button>
                </div>
            @endif
        </div>
        
        {{-- Page Content --}}
        @yield('content')
    </div>
</main>

{{-- Footer Section --}}
@include('frontend.layout.footer')

{{-- Customer Dashboard JavaScript --}}
<script>
    // Customer Panel Application
    const CustomerApp = {
        // Initialize all components
        init() {
            this.initToastr();
            this.initConfirmDialogs();
            this.handleAjaxErrors();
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
            $(document).on('click', '[data-confirm]', function (e) {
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
        CustomerApp.init();
    });
</script>