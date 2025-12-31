@extends('backend.admin.layouts.app')

@section('title', 'Branding & Media Settings')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Branding & Media</h1>
            <p class="text-muted mb-0">Manage logos, images, and visual branding elements</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Settings</a></li>
                <li class="breadcrumb-item active">Branding & Media</li>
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
                    <i class="bi bi-palette text-white"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0">Brand Assets</h5>
                    <small class="text-muted">Upload and manage your brand's visual identity</small>
                </div>
            </div>
        </div>
        
        <form action="{{ route('admin.settings.branding-media.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="card-body">
                <div class="row g-4">
                    <!-- Logo Light -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-sun text-warning me-2"></i>
                                <h6 class="mb-0">Light Theme Logo</h6>
                            </div>
                            @if($settings['logo_light'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['logo_light']) }}" 
                                         alt="Light Logo" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="logo_light" accept="image/*">
                            <small class="text-muted">Recommended: PNG format, transparent background</small>
                        </div>
                    </div>

                    <!-- Logo Dark -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-moon text-primary me-2"></i>
                                <h6 class="mb-0">Dark Theme Logo</h6>
                            </div>
                            @if($settings['logo_dark'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['logo_dark']) }}" 
                                         alt="Dark Logo" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="logo_dark" accept="image/*">
                            <small class="text-muted">Recommended: PNG format, transparent background</small>
                        </div>
                    </div>

                    <!-- Mobile Logo -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-phone text-success me-2"></i>
                                <h6 class="mb-0">Mobile Logo</h6>
                            </div>
                            @if($settings['logo_mobile'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['logo_mobile']) }}" 
                                         alt="Mobile Logo" class="img-thumbnail" style="max-height: 60px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="logo_mobile" accept="image/*">
                            <small class="text-muted">Compact version for mobile devices</small>
                        </div>
                    </div>

                    <!-- Favicon -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-bookmark text-info me-2"></i>
                                <h6 class="mb-0">Favicon</h6>
                            </div>
                            @if($settings['favicon'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['favicon']) }}" 
                                         alt="Favicon" class="img-thumbnail" style="max-height: 32px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="favicon" accept=".ico,.png">
                            <small class="text-muted">32x32px ICO or PNG format</small>
                        </div>
                    </div>

                    <!-- App Icon -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-app text-purple me-2"></i>
                                <h6 class="mb-0">App Icon</h6>
                            </div>
                            @if($settings['app_icon'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['app_icon']) }}" 
                                         alt="App Icon" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="app_icon" accept="image/*">
                            <small class="text-muted">Square format, 512x512px recommended</small>
                        </div>
                    </div>

                    <!-- Default Background -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-image text-secondary me-2"></i>
                                <h6 class="mb-0">Default Background</h6>
                            </div>
                            @if($settings['default_background_image'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['default_background_image']) }}" 
                                         alt="Background" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="default_background_image" accept="image/*">
                            <small class="text-muted">High resolution background image</small>
                        </div>
                    </div>

                    <!-- Login Logo -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-box-arrow-in-right text-primary me-2"></i>
                                <h6 class="mb-0">Login Page Logo</h6>
                            </div>
                            @if($settings['login_logo'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['login_logo']) }}" 
                                         alt="Login Logo" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="login_logo" accept="image/*">
                            <small class="text-muted">Logo displayed on login/register pages</small>
                        </div>
                    </div>

                    <!-- Login Background -->
                    <div class="col-lg-6">
                        <div class="border rounded-3 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-image-fill text-info me-2"></i>
                                <h6 class="mb-0">Login Background</h6>
                            </div>
                            @if($settings['login_background'] ?? false)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $settings['login_background']) }}" 
                                         alt="Login Background" class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="login_background" accept="image/*">
                            <small class="text-muted">Background for authentication pages</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Image Guidelines:</strong> For best results, use high-quality images. Logos should have transparent backgrounds. Maximum file size: 2MB per image.
                </div>
            </div>
            
            <div class="card-footer bg-light border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-cloud-upload me-1"></i>
                        Images will be optimized automatically
                    </small>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>Upload & Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection