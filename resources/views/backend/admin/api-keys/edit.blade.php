@extends('backend.admin.layouts.app')

@section('title', 'Edit API Key')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">Edit API Key</h1>
                    <p class="page-subtitle-admin">Update API key configuration</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.api-keys.show', $apiKey->id) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                    <a href="{{ route('admin.api-keys.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">API Key Information</h4>
                    </div>
                    <div class="card-body-admin">
                        <form method="POST" action="{{ route('admin.api-keys.update', $apiKey->id) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Key Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $apiKey->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="provider" class="form-label">Provider *</label>
                                    <input type="text" class="form-control @error('provider') is-invalid @enderror" 
                                           id="provider" name="provider" value="{{ old('provider', $apiKey->provider) }}" 
                                           placeholder="e.g., openai, stripe, aws" required>
                                    @error('provider')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="service_type" class="form-label">Service Type *</label>
                                    <select class="form-select @error('service_type') is-invalid @enderror" id="service_type" name="service_type" required>
                                        <option value="">Select Service Type</option>
                                        <option value="ai" {{ old('service_type', $apiKey->service_type) == 'ai' ? 'selected' : '' }}>AI</option>
                                        <option value="payment" {{ old('service_type', $apiKey->service_type) == 'payment' ? 'selected' : '' }}>Payment</option>
                                        <option value="storage" {{ old('service_type', $apiKey->service_type) == 'storage' ? 'selected' : '' }}>Storage</option>
                                        <option value="communication" {{ old('service_type', $apiKey->service_type) == 'communication' ? 'selected' : '' }}>Communication</option>
                                    </select>
                                    @error('service_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="region" class="form-label">Region</label>
                                    <input type="text" class="form-control @error('region') is-invalid @enderror" 
                                           id="region" name="region" value="{{ old('region', $apiKey->region) }}" 
                                           placeholder="e.g., us-east-1, eu-west-1">
                                    @error('region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="api_key" class="form-label">API Key *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('api_key') is-invalid @enderror" 
                                           id="api_key" name="api_key" value="{{ old('api_key', $apiKey->api_key) }}" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-api-key">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('api_key')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="secret_key" class="form-label">Secret Key</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('secret_key') is-invalid @enderror" 
                                           id="secret_key" name="secret_key" value="{{ old('secret_key', $apiKey->secret_key) }}">
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-secret-key">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Optional - for services requiring both API key and secret</small>
                                @error('secret_key')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="rate_limit" class="form-label">Rate Limit</label>
                                    <input type="number" class="form-control @error('rate_limit') is-invalid @enderror" 
                                           id="rate_limit" name="rate_limit" value="{{ old('rate_limit', $apiKey->rate_limit) }}" min="0">
                                    <small class="text-muted">Requests per hour (leave empty for unlimited)</small>
                                    @error('rate_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_fallback" name="is_fallback" value="1" 
                                               {{ old('is_fallback', $apiKey->is_fallback) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_fallback">Fallback Key</label>
                                        <small class="d-block text-muted">Use as backup when primary keys fail</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="config" class="form-label">Configuration (JSON)</label>
                                <textarea class="form-control @error('config') is-invalid @enderror" 
                                          id="config" name="config" rows="5" placeholder='{"timeout": 30, "retries": 3}'>{{ old('config', $apiKey->config ? json_encode($apiKey->config, JSON_PRETTY_PRINT) : '') }}</textarea>
                                <small class="text-muted">Additional configuration as JSON format</small>
                                @error('config')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', $apiKey->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update API Key
                                </button>
                                <a href="{{ route('admin.api-keys.show', $apiKey->id) }}" class="btn btn-outline-info">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                <a href="{{ route('admin.api-keys.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle API key visibility
    document.getElementById('toggle-api-key').addEventListener('click', function() {
        const input = document.getElementById('api_key');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    // Toggle secret key visibility
    document.getElementById('toggle-secret-key').addEventListener('click', function() {
        const input = document.getElementById('secret_key');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});
</script>
@endpush