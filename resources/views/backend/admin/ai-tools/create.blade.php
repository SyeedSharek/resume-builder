@extends('backend.admin.layouts.app')

@section('title', 'Create AI Tool')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">Create AI Tool</h1>
                    <p class="page-subtitle-admin">Add new AI tool configuration</p>
                </div>
                <a href="{{ route('admin.ai-tools.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Tool Information</h4>
                    </div>
                    <div class="card-body-admin">
                        <form method="POST" action="{{ route('admin.ai-tools.store') }}">
                            @csrf
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Tool Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">Slug *</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" name="slug" value="{{ old('slug') }}" required>
                                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="text" {{ old('category') == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="image" {{ old('category') == 'image' ? 'selected' : '' }}>Image</option>
                                        <option value="audio" {{ old('category') == 'audio' ? 'selected' : '' }}>Audio</option>
                                        <option value="video" {{ old('category') == 'video' ? 'selected' : '' }}>Video</option>
                                    </select>
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="provider" class="form-label">Provider</label>
                                    <input type="text" class="form-control @error('provider') is-invalid @enderror" 
                                           id="provider" name="provider" value="{{ old('provider') }}" placeholder="e.g., openai, anthropic">
                                    @error('provider')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="request_limit" class="form-label">Request Limit</label>
                                    <input type="number" class="form-control @error('request_limit') is-invalid @enderror" 
                                           id="request_limit" name="request_limit" value="{{ old('request_limit') }}" min="0">
                                    <small class="text-muted">Leave empty for unlimited</small>
                                    @error('request_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="cost_per_request" class="form-label">Cost per Request</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control @error('cost_per_request') is-invalid @enderror" 
                                               id="cost_per_request" name="cost_per_request" value="{{ old('cost_per_request', 0) }}" 
                                               min="0" step="0.0001">
                                    </div>
                                    @error('cost_per_request')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Role Access</label>
                                <div class="row">
                                    @foreach($roles as $role)
                                        <div class="col-md-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="role_access[]" 
                                                       value="{{ $role->name }}" id="role_{{ $role->id }}"
                                                       {{ in_array($role->name, old('role_access', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="role_{{ $role->id }}">
                                                    {{ ucfirst($role->name) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="settings" class="form-label">Settings (JSON)</label>
                                <textarea class="form-control @error('settings') is-invalid @enderror" 
                                          id="settings" name="settings" rows="5" placeholder='{"model": "gpt-4", "max_tokens": 2000}'>{{ old('settings') }}</textarea>
                                <small class="text-muted">Enter configuration as JSON format</small>
                                @error('settings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Create Tool
                                </button>
                                <a href="{{ route('admin.ai-tools.index') }}" class="btn btn-outline-secondary">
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
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function() {
        const slug = this.value.toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.getElementById('slug').value = slug;
    });
});
</script>
@endpush