@extends('backend.admin.layouts.app')

@section('title', 'Email & SMTP Settings')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Email & SMTP Settings</h1>
            <p class="text-muted mb-0">Configure email delivery and notification preferences</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item active">Email & SMTP</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.email-smtp-notifications.update') }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        
        <!-- SMTP Configuration -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                        <i class="bi bi-envelope-gear text-white"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">SMTP Configuration</h5>
                        <small class="text-muted">Configure your email server settings</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select" id="mail_driver" name="mail_driver">
                                <option value="smtp" {{ ($settings['mail_driver'] ?? '') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" {{ ($settings['mail_driver'] ?? '') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mailgun" {{ ($settings['mail_driver'] ?? '') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="ses" {{ ($settings['mail_driver'] ?? '') == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                            </select>
                            <label for="mail_driver"><i class="bi bi-gear me-2"></i>Mail Driver</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mail_host') is-invalid @enderror" 
                                   id="mail_host" name="mail_host" placeholder="SMTP Host"
                                   value="{{ old('mail_host', $settings['mail_host'] ?? '') }}" required>
                            <label for="mail_host"><i class="bi bi-server me-2"></i>SMTP Host</label>
                            @error('mail_host')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="number" class="form-control @error('mail_port') is-invalid @enderror" 
                                   id="mail_port" name="mail_port" placeholder="SMTP Port"
                                   value="{{ old('mail_port', $settings['mail_port'] ?? '587') }}" required>
                            <label for="mail_port"><i class="bi bi-plug me-2"></i>SMTP Port</label>
                            @error('mail_port')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select" id="mail_encryption" name="mail_encryption">
                                <option value="tls" {{ ($settings['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ ($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="" {{ ($settings['mail_encryption'] ?? '') == '' ? 'selected' : '' }}>None</option>
                            </select>
                            <label for="mail_encryption"><i class="bi bi-shield-lock me-2"></i>Encryption</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="mail_username" name="mail_username" 
                                   placeholder="SMTP Username" value="{{ old('mail_username', $settings['mail_username'] ?? '') }}">
                            <label for="mail_username"><i class="bi bi-person me-2"></i>SMTP Username</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                   placeholder="SMTP Password" value="{{ old('mail_password', $settings['mail_password'] ?? '') }}">
                            <label for="mail_password"><i class="bi bi-key me-2"></i>SMTP Password</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Email Settings -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-circle p-2 me-3">
                        <i class="bi bi-envelope text-white"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">Email Settings</h5>
                        <small class="text-muted">Configure sender information and preferences</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="email" class="form-control @error('mail_from_address') is-invalid @enderror" 
                                   id="mail_from_address" name="mail_from_address" placeholder="From Email Address"
                                   value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}" required>
                            <label for="mail_from_address"><i class="bi bi-envelope-at me-2"></i>From Email Address</label>
                            @error('mail_from_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mail_from_name') is-invalid @enderror" 
                                   id="mail_from_name" name="mail_from_name" placeholder="From Name"
                                   value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}" required>
                            <label for="mail_from_name"><i class="bi bi-person-badge me-2"></i>From Name</label>
                            @error('mail_from_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="email_notifications_enabled" 
                                   name="email_notifications_enabled" value="1" 
                                   {{ ($settings['email_notifications_enabled'] ?? '') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="email_notifications_enabled">
                                <strong>Enable Email Notifications</strong>
                                <br><small class="text-muted">Allow the system to send automated emails</small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Email -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-gradient rounded-circle p-2 me-3">
                        <i class="bi bi-send text-white"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">Test Email Configuration</h5>
                        <small class="text-muted">Send a test email to verify your settings</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="test_email" placeholder="Test Email Address">
                            <label for="test_email"><i class="bi bi-envelope-check me-2"></i>Test Email Address</label>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <button type="button" class="btn btn-outline-info w-100" onclick="sendTestEmail()">
                            <i class="bi bi-send me-2"></i>Send Test Email
                        </button>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> Save your settings first before sending a test email.
                </div>
            </div>
            
            <div class="card-footer bg-light border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Common ports: 587 (TLS), 465 (SSL), 25 (Unsecured)
                    </small>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Save Configuration
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function sendTestEmail() {
    const email = document.getElementById('test_email').value;
    if (!email) {
        alert('Please enter a test email address');
        return;
    }
    
    // Add your test email functionality here
    alert('Test email functionality would be implemented here');
}

(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>
@endsection