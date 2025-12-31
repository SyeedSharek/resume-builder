@extends('backend.admin.layouts.app')

@section('title', 'Contact Information Settings')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Contact Information</h1>
            <p class="text-muted mb-0">Manage contact details and social media links</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item active">Contact Information</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.contact-information.update') }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        
        <!-- Contact Details -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                        <i class="bi bi-telephone text-white"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">Contact Details</h5>
                        <small class="text-muted">Primary contact information for your organization</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="email" class="form-control @error('support_email') is-invalid @enderror" 
                                   id="support_email" name="support_email" placeholder="Support Email"
                                   value="{{ old('support_email', $settings['support_email'] ?? '') }}" required>
                            <label for="support_email"><i class="bi bi-envelope me-2"></i>Support Email</label>
                            @error('support_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="email" class="form-control @error('admin_email') is-invalid @enderror" 
                                   id="admin_email" name="admin_email" placeholder="Admin Email"
                                   value="{{ old('admin_email', $settings['admin_email'] ?? '') }}" required>
                            <label for="admin_email"><i class="bi bi-person-gear me-2"></i>Admin Email</label>
                            @error('admin_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="tel" class="form-control" id="contact_phone" name="contact_phone" 
                                   placeholder="Phone Number" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                            <label for="contact_phone"><i class="bi bi-telephone me-2"></i>Phone Number</label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="google_maps_api_key" name="google_maps_api_key" 
                                   placeholder="Google Maps API Key" value="{{ old('google_maps_api_key', $settings['google_maps_api_key'] ?? '') }}">
                            <label for="google_maps_api_key"><i class="bi bi-geo-alt me-2"></i>Google Maps API Key</label>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="company_address" name="company_address" 
                                      placeholder="Company Address" style="height: 100px">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                            <label for="company_address"><i class="bi bi-building me-2"></i>Company Address</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-circle p-2 me-3">
                        <i class="bi bi-share text-white"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">Social Media Links</h5>
                        <small class="text-muted">Connect your social media profiles</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="bi bi-facebook"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_facebook" name="social_facebook" 
                                       placeholder="Facebook URL" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}">
                                <label for="social_facebook">Facebook URL</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-info text-white">
                                <i class="bi bi-twitter"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_twitter" name="social_twitter" 
                                       placeholder="Twitter URL" value="{{ old('social_twitter', $settings['social_twitter'] ?? '') }}">
                                <label for="social_twitter">Twitter URL</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-gradient text-white" style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%);">
                                <i class="bi bi-instagram"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_instagram" name="social_instagram" 
                                       placeholder="Instagram URL" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}">
                                <label for="social_instagram">Instagram URL</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text text-white" style="background-color: #0077b5;">
                                <i class="bi bi-linkedin"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_linkedin" name="social_linkedin" 
                                       placeholder="LinkedIn URL" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}">
                                <label for="social_linkedin">LinkedIn URL</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-danger text-white">
                                <i class="bi bi-youtube"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_youtube" name="social_youtube" 
                                       placeholder="YouTube URL" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}">
                                <label for="social_youtube">YouTube URL</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-white">
                                <i class="bi bi-tiktok"></i>
                            </span>
                            <div class="form-floating">
                                <input type="url" class="form-control" id="social_tiktok" name="social_tiktok" 
                                       placeholder="TikTok URL" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}">
                                <label for="social_tiktok">TikTok URL</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Social links will appear in your site footer and contact pages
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
        </div>
    </form>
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