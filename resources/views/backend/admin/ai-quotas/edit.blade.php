@extends('backend.admin.layouts.app')

@section('title', 'Edit AI Quota')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="page-title-admin">Edit AI Quota</h1>
                    <p class="page-subtitle-admin">Update quota information</p>
                </div>
                <div class="btn-group flex-wrap">
                    <a href="{{ route('admin.ai-quotas.show', $aiQuota->id) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                    <a href="{{ route('admin.ai-quotas.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Quota Information</h4>
                    </div>
                    <div class="card-body-admin">
                        <form method="POST" action="{{ route('admin.ai-quotas.update', $aiQuota->id) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Quota Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $aiQuota->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="role_id" class="form-label">Assigned Role</label>
                                    <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id">
                                        <option value="">All Roles</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ old('role_id', $aiQuota->role_id) == $role->id ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="quota_type" class="form-label">Quota Type *</label>
                                    <select class="form-select @error('quota_type') is-invalid @enderror" id="quota_type" name="quota_type" required>
                                        <option value="">Select Type</option>
                                        <option value="request" {{ old('quota_type', $aiQuota->quota_type) == 'request' ? 'selected' : '' }}>Request</option>
                                        <option value="token" {{ old('quota_type', $aiQuota->quota_type) == 'token' ? 'selected' : '' }}>Token</option>
                                        <option value="storage" {{ old('quota_type', $aiQuota->quota_type) == 'storage' ? 'selected' : '' }}>Storage</option>
                                        <option value="time" {{ old('quota_type', $aiQuota->quota_type) == 'time' ? 'selected' : '' }}>Time</option>
                                    </select>
                                    @error('quota_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="period" class="form-label">Period *</label>
                                    <select class="form-select @error('period') is-invalid @enderror" id="period" name="period" required>
                                        <option value="">Select Period</option>
                                        <option value="daily" {{ old('period', $aiQuota->period) == 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ old('period', $aiQuota->period) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ old('period', $aiQuota->period) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        <option value="yearly" {{ old('period', $aiQuota->period) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                    @error('period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="limit_value" class="form-label">Limit Value *</label>
                                    <input type="number" class="form-control @error('limit_value') is-invalid @enderror" 
                                           id="limit_value" name="limit_value" value="{{ old('limit_value', $aiQuota->limit_value) }}" min="0" required>
                                    @error('limit_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="overage_cost" class="form-label">Overage Cost</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control @error('overage_cost') is-invalid @enderror" 
                                               id="overage_cost" name="overage_cost" value="{{ old('overage_cost', $aiQuota->overage_cost) }}" 
                                               min="0" step="0.0001">
                                    </div>
                                    @error('overage_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', $aiQuota->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="allow_overage" name="allow_overage" value="1" 
                                               {{ old('allow_overage', $aiQuota->allow_overage) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allow_overage">Allow Overage</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Quota
                                </button>
                                <a href="{{ route('admin.ai-quotas.show', $aiQuota->id) }}" class="btn btn-outline-info">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                <a href="{{ route('admin.ai-quotas.index') }}" class="btn btn-outline-secondary">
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