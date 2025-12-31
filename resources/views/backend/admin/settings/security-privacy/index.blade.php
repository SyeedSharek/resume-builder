@extends('backend.admin.layouts.app')

@section('title', 'Security & Privacy Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-shield-check-fill me-2"></i>Security & Privacy Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.security-privacy.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h5 class="mb-3">Security Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="force_https" 
                                               name="force_https" value="1" 
                                               {{ ($settings['force_https'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="force_https">
                                            Force HTTPS/SSL
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="cors_enabled" 
                                               name="cors_enabled" value="1" 
                                               {{ ($settings['cors_enabled'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cors_enabled">
                                            Enable CORS
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="csp_header" class="form-label">Content Security Policy (CSP) Header</label>
                            <textarea class="form-control" id="csp_header" name="csp_header" rows="3">{{ $settings['csp_header'] ?? '' }}</textarea>
                            <small class="text-muted">Define content security policy rules</small>
                        </div>

                        <h5 class="mb-3">Privacy Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="privacy_policy_url" class="form-label">Privacy Policy URL</label>
                                    <input type="url" class="form-control" id="privacy_policy_url" name="privacy_policy_url" 
                                           value="{{ $settings['privacy_policy_url'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="terms_conditions_url" class="form-label">Terms & Conditions URL</label>
                                    <input type="url" class="form-control" id="terms_conditions_url" name="terms_conditions_url" 
                                           value="{{ $settings['terms_conditions_url'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">GDPR Compliance</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="gdpr_consent_enabled" 
                                               name="gdpr_consent_enabled" value="1" 
                                               {{ ($settings['gdpr_consent_enabled'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="gdpr_consent_enabled">
                                            GDPR Consent Required
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="data_retention_period" class="form-label">Data Retention Period (days)</label>
                                    <input type="number" class="form-control" id="data_retention_period" name="data_retention_period" 
                                           value="{{ $settings['data_retention_period'] ?? '' }}" min="30" max="3650">
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> These settings affect the security and privacy compliance of your platform. 
                            Please ensure you understand the implications before making changes.
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection