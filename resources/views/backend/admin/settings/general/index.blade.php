@extends('backend.admin.layouts.app')

@section('title', 'General Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">General Settings</h1>
                    <p class="page-subtitle-admin">Configure basic platform settings and preferences</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Platform Configuration</h4>
                    </div>
                    <div class="card-body-admin">
                        <form method="POST" action="{{ route('admin.settings.general.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            {{-- Basic Information Tab --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">Basic Information</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Site Name <span class="text-danger">*</span></label>
                                    <input type="text" name="site_name" class="form-control @error('site_name') is-invalid @enderror" 
                                           value="{{ old('site_name', $settings['site_name']) }}" required>
                                    @error('site_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Site Email <span class="text-danger">*</span></label>
                                    <input type="email" name="site_email" class="form-control @error('site_email') is-invalid @enderror" 
                                           value="{{ old('site_email', $settings['site_email']) }}" required>
                                    @error('site_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Site Phone</label>
                                    <input type="text" name="site_phone" class="form-control @error('site_phone') is-invalid @enderror" 
                                           value="{{ old('site_phone', $settings['site_phone']) }}">
                                    @error('site_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="site_address" class="form-control @error('site_address') is-invalid @enderror" 
                                           value="{{ old('site_address', $settings['site_address']) }}">
                                    @error('site_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Site Description</label>
                                    <textarea name="site_description" class="form-control @error('site_description') is-invalid @enderror" 
                                              rows="3">{{ old('site_description', $settings['site_description']) }}</textarea>
                                    @error('site_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Branding Tab --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">Branding</h5>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Site Logo</label>
                                    <input type="file" name="site_logo" class="form-control @error('site_logo') is-invalid @enderror" 
                                           accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImage(this, 'logo-preview')">
                                    <small class="text-muted">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                    @error('site_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($settings['site_logo'])
                                        <div class="mt-2">
                                            <img id="logo-preview" src="{{ asset('storage/' . $settings['site_logo']) }}" 
                                                 alt="Current Logo" class="img-thumbnail" style="max-height: 100px;">
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <img id="logo-preview" src="#" alt="Logo Preview" class="img-thumbnail d-none" style="max-height: 100px;">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Site Favicon</label>
                                    <input type="file" name="site_favicon" class="form-control @error('site_favicon') is-invalid @enderror" 
                                           accept="image/x-icon,image/png" onchange="previewImage(this, 'favicon-preview')">
                                    <small class="text-muted">Accepted formats: ICO, PNG. Max size: 512KB</small>
                                    @error('site_favicon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($settings['site_favicon'])
                                        <div class="mt-2">
                                            <img id="favicon-preview" src="{{ asset('storage/' . $settings['site_favicon']) }}" 
                                                 alt="Current Favicon" class="img-thumbnail" style="max-height: 50px;">
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <img id="favicon-preview" src="#" alt="Favicon Preview" class="img-thumbnail d-none" style="max-height: 50px;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Localization Tab --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">Localization</h5>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Default Currency <span class="text-danger">*</span></label>
                                    <select name="currency" class="form-select @error('currency') is-invalid @enderror" required>
                                        <option value="USD" {{ old('currency', $settings['currency']) == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                        <option value="EUR" {{ old('currency', $settings['currency']) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                        <option value="GBP" {{ old('currency', $settings['currency']) == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                    </select>
                                    @error('currency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Timezone <span class="text-danger">*</span></label>
                                    <select name="timezone" class="form-select @error('timezone') is-invalid @enderror" required>
                                        <option value="UTC" {{ old('timezone', $settings['timezone']) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                        <option value="America/New_York" {{ old('timezone', $settings['timezone']) == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                        <option value="America/Chicago" {{ old('timezone', $settings['timezone']) == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                        <option value="America/Los_Angeles" {{ old('timezone', $settings['timezone']) == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                        <option value="Europe/London" {{ old('timezone', $settings['timezone']) == 'Europe/London' ? 'selected' : '' }}>London Time</option>
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Date Format <span class="text-danger">*</span></label>
                                    <select name="date_format" class="form-select @error('date_format') is-invalid @enderror" required>
                                        <option value="Y-m-d" {{ old('date_format', $settings['date_format']) == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                        <option value="m/d/Y" {{ old('date_format', $settings['date_format']) == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                        <option value="d/m/Y" {{ old('date_format', $settings['date_format']) == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                    </select>
                                    @error('date_format')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Save Settings
                                </button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ms-2">
                                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">System Information</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="info-item">
                            <strong>Laravel Version:</strong>
                            <span class="text-muted">{{ app()->version() }}</span>
                        </div>
                        <div class="info-item">
                            <strong>PHP Version:</strong>
                            <span class="text-muted">{{ PHP_VERSION }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Environment:</strong>
                            <span class="badge bg-{{ config('app.env') === 'production' ? 'success' : 'warning' }}">
                                {{ ucfirst(config('app.env')) }}
                            </span>
                        </div>
                        <div class="info-item">
                            <strong>Debug Mode:</strong>
                            <span class="badge bg-{{ config('app.debug') ? 'danger' : 'success' }}">
                                {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card card-admin mt-3">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Quick Actions</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-people"></i> Manage Users
                            </a>
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-shield"></i> Manage Roles
                            </a>
                            <a href="{{ route('admin.system-health.index') }}" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-heart-pulse"></i> System Health
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Show success message if exists
        @if(session('success'))
            if (typeof toastr !== 'undefined') {
                toastr.success('{{ session('success') }}');
            }
        @endif
    </script>
@endpush

@push('styles')
    <style>
        .section-title {
            color: #495057;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .img-thumbnail {
            border: 2px solid #dee2e6;
            border-radius: 0.375rem;
        }
    </style>
@endpush