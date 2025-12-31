@extends('backend.admin.layouts.app')

@section('title', 'General Settings')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">General Settings</h1>
            <p class="page-subtitle">Configure basic platform settings and preferences.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Platform Configuration</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.general.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Application Name</label>
                            <input type="text" name="app_name" class="form-control" value="{{ config('app.name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Application URL</label>
                            <input type="url" name="app_url" class="form-control" value="{{ config('app.url') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Currency</label>
                            <select name="currency" class="form-select">
                                <option value="USD">USD - US Dollar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="GBP">GBP - British Pound</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Language</label>
                            <select name="language" class="form-select">
                                <option value="en">English</option>
                                <option value="es">Spanish</option>
                                <option value="fr">French</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <select name="timezone" class="form-select">
                                <option value="UTC">UTC</option>
                                <option value="America/New_York">Eastern Time</option>
                                <option value="America/Chicago">Central Time</option>
                                <option value="America/Los_Angeles">Pacific Time</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date Format</label>
                            <select name="date_format" class="form-select">
                                <option value="Y-m-d">YYYY-MM-DD</option>
                                <option value="m/d/Y">MM/DD/YYYY</option>
                                <option value="d/m/Y">DD/MM/YYYY</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Platform Description</label>
                            <textarea name="description" class="form-control" rows="3">AI-powered resume builder with job marketplace and learning management system.</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">System Information</h5>
            </div>
            <div class="card-body">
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
    </div>
</div>
@endsection

@push('styles')
<style>
.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f1f5f9;
}
.info-item:last-child {
    border-bottom: none;
}
</style>
@endpush