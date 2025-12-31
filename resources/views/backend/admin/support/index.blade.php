@extends('backend.admin.layouts.app')

@section('title', 'Support Center')

@section('content')
<div class="container-fluid px-4 mt-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Support Center</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Support Center</h1>
            <p class="text-muted mb-0">Get help, documentation, and technical support</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-gradient rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-headset text-white fs-4"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">Live Chat</h6>
                    <p class="text-muted small mb-3">Get instant help from our support team</p>
                    <button class="btn btn-primary btn-sm">Start Chat</button>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-gradient rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-envelope text-white fs-4"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">Email Support</h6>
                    <p class="text-muted small mb-3">Send us a detailed message</p>
                    <a href="mailto:support@ai-cv-maker.com" class="btn btn-success btn-sm">Send Email</a>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-gradient rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-book text-white fs-4"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">Documentation</h6>
                    <p class="text-muted small mb-3">Browse our comprehensive guides</p>
                    <button class="btn btn-info btn-sm">View Docs</button>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-gradient rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-telephone text-white fs-4"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">Phone Support</h6>
                    <p class="text-muted small mb-3">Call us for urgent issues</p>
                    <a href="tel:+1-800-123-4567" class="btn btn-warning btn-sm">Call Now</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- FAQ Section -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-question-circle me-2 text-primary"></i>Frequently Asked Questions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How do I reset a user's password?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Navigate to Users → Select User → Click "Reset Password" button. The user will receive an email with reset instructions.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    How do I configure payment settings?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Go to Settings → Payment Gateway Settings. Configure your Stripe keys and other payment options there.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    How do I monitor system performance?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Use the System Health page to monitor server status, memory usage, and performance metrics in real-time.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    How do I backup the database?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Use the command: <code>php artisan backup:run</code> or set up automated backups through your hosting provider.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle me-2 text-info"></i>Support Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Support Hours</small>
                        <p class="mb-0 fw-medium">24/7 Available</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Response Time</small>
                        <p class="mb-0 fw-medium">Within 2 hours</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <p class="mb-0 fw-medium">support@ai-cv-maker.com</p>
                    </div>
                    <div>
                        <small class="text-muted">Phone</small>
                        <p class="mb-0 fw-medium">+1 (800) 123-4567</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-tools me-2 text-secondary"></i>Quick Tools
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.system-health.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-heart-pulse me-2"></i>System Health
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-list-ul me-2"></i>Activity Logs
                        </a>
                        <button class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-arrow-clockwise me-2"></i>Clear Cache
                        </button>
                        <button class="btn btn-outline-info btn-sm">
                            <i class="bi bi-download me-2"></i>Export Logs
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-server me-2 text-success"></i>System Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                                <i class="bi bi-check-circle text-success fs-3 mb-2"></i>
                                <h6 class="mb-1">Database</h6>
                                <span class="badge bg-success">Online</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                                <i class="bi bi-check-circle text-success fs-3 mb-2"></i>
                                <h6 class="mb-1">File Storage</h6>
                                <span class="badge bg-success">Online</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                                <i class="bi bi-check-circle text-success fs-3 mb-2"></i>
                                <h6 class="mb-1">Email Service</h6>
                                <span class="badge bg-success">Online</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-warning bg-opacity-10 rounded">
                                <i class="bi bi-exclamation-triangle text-warning fs-3 mb-2"></i>
                                <h6 class="mb-1">Cache</h6>
                                <span class="badge bg-warning">Needs Attention</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s ease-in-out;
}

.hover-card:hover {
    transform: translateY(-5px);
}

.accordion-button:not(.collapsed) {
    background-color: #f8f9fa;
    color: #0d6efd;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: transparent;
}
</style>

@endsection