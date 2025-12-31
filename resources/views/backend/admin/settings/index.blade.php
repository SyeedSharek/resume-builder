@extends('backend.admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Settings</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.general-information.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-info-circle fs-1 text-primary"></i>
                                    <h5 class="mt-2">General Information</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.branding-media.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-palette fs-1 text-primary"></i>
                                    <h5 class="mt-2">Branding & Media</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.contact-information.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-telephone fs-1 text-primary"></i>
                                    <h5 class="mt-2">Contact Information</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.seo-analytics.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-bar-chart-line fs-1 text-primary"></i>
                                    <h5 class="mt-2">SEO & Analytics</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.email-smtp-notifications.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-envelope fs-1 text-primary"></i>
                                    <h5 class="mt-2">Email & SMTP</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.payment-gateway-settings.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-credit-card fs-1 text-primary"></i>
                                    <h5 class="mt-2">Payment Gateway</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.user-authentication-settings.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-person-gear fs-1 text-primary"></i>
                                    <h5 class="mt-2">User Authentication</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.security-privacy.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-shield-lock fs-1 text-primary"></i>
                                    <h5 class="mt-2">Security & Privacy</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.localization-regional-settings.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-globe fs-1 text-primary"></i>
                                    <h5 class="mt-2">Localization</h5>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.settings.performance-caching.index') }}" class="card text-decoration-none">
                                <div class="card-body text-center">
                                    <i class="bi bi-speedometer fs-1 text-primary"></i>
                                    <h5 class="mt-2">Performance & Caching</h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection