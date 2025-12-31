@extends('backend.admin.layouts.app')

@section('title', 'General Information Settings')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">General Information</h1>
            <p class="text-muted mb-0">Configure basic site information and default settings</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item active">General Information</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                    <i class="bi bi-info-circle text-white"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">Site Configuration</h5>
                    <small class="text-muted">Manage your site's basic information and preferences</small>
                </div>
            </div>
        </div>
        
        <form action="{{ route('admin.settings.general-information.update') }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')
            
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                                   id="site_name" name="site_name" placeholder="Site Name"
                                   value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                            <label for="site_name"><i class="bi bi-globe me-2"></i>Site Name</label>
                            @error('site_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="site_tagline" name="site_tagline" 
                                   placeholder="Site Tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}">
                            <label for="site_tagline"><i class="bi bi-tag me-2"></i>Site Tagline</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select @error('default_language') is-invalid @enderror" 
                                    id="default_language" name="default_language" required>
                                <option value="en" {{ ($settings['default_language'] ?? '') == 'en' ? 'selected' : '' }}>English</option>
                                <option value="es" {{ ($settings['default_language'] ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                                <option value="fr" {{ ($settings['default_language'] ?? '') == 'fr' ? 'selected' : '' }}>French</option>
                                <option value="de" {{ ($settings['default_language'] ?? '') == 'de' ? 'selected' : '' }}>German</option>
                            </select>
                            <label for="default_language"><i class="bi bi-translate me-2"></i>Default Language</label>
                            @error('default_language')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select" id="timezone" name="timezone">
                                <option value="UTC" {{ ($settings['timezone'] ?? '') == 'UTC' ? 'selected' : '' }}>UTC (Coordinated Universal Time)</option>
                                <option value="America/New_York" {{ ($settings['timezone'] ?? '') == 'America/New_York' ? 'selected' : '' }}>Eastern Time (ET)</option>
                                <option value="America/Chicago" {{ ($settings['timezone'] ?? '') == 'America/Chicago' ? 'selected' : '' }}>Central Time (CT)</option>
                                <option value="America/Denver" {{ ($settings['timezone'] ?? '') == 'America/Denver' ? 'selected' : '' }}>Mountain Time (MT)</option>
                                <option value="America/Los_Angeles" {{ ($settings['timezone'] ?? '') == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time (PT)</option>
                                <option value="Europe/London" {{ ($settings['timezone'] ?? '') == 'Europe/London' ? 'selected' : '' }}>London (GMT)</option>
                                <option value="Europe/Paris" {{ ($settings['timezone'] ?? '') == 'Europe/Paris' ? 'selected' : '' }}>Paris (CET)</option>
                                <option value="Asia/Tokyo" {{ ($settings['timezone'] ?? '') == 'Asia/Tokyo' ? 'selected' : '' }}>Tokyo (JST)</option>
                            </select>
                            <label for="timezone"><i class="bi bi-clock me-2"></i>Timezone</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select @error('default_currency') is-invalid @enderror" 
                                    id="default_currency" name="default_currency" required>
                                <option value="USD" {{ ($settings['default_currency'] ?? '') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                <option value="EUR" {{ ($settings['default_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                <option value="GBP" {{ ($settings['default_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                <option value="CAD" {{ ($settings['default_currency'] ?? '') == 'CAD' ? 'selected' : '' }}>CAD - Canadian Dollar</option>
                                <option value="AUD" {{ ($settings['default_currency'] ?? '') == 'AUD' ? 'selected' : '' }}>AUD - Australian Dollar</option>
                            </select>
                            <label for="default_currency"><i class="bi bi-currency-dollar me-2"></i>Default Currency</label>
                            @error('default_currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="url" class="form-control @error('site_url') is-invalid @enderror" 
                                   id="site_url" name="site_url" placeholder="Site URL"
                                   value="{{ old('site_url', $settings['site_url'] ?? '') }}" required>
                            <label for="site_url"><i class="bi bi-link-45deg me-2"></i>Site URL</label>
                            @error('site_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select class="form-select" id="default_user_role" name="default_user_role">
                                <option value="customer" {{ ($settings['default_user_role'] ?? '') == 'customer' ? 'selected' : '' }}>Customer</option>
                                <option value="instructor" {{ ($settings['default_user_role'] ?? '') == 'instructor' ? 'selected' : '' }}>Instructor</option>
                                <option value="recruiter" {{ ($settings['default_user_role'] ?? '') == 'recruiter' ? 'selected' : '' }}>Recruiter</option>
                            </select>
                            <label for="default_user_role"><i class="bi bi-person-badge me-2"></i>Default User Role</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Changes will take effect immediately after saving
                    </small>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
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