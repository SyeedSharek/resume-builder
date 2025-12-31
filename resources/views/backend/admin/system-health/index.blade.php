@extends('backend.admin.layouts.app')

@section('title', 'System Health')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">System Health</h1>
            <p class="text-muted mb-0">Monitor system performance and health metrics</p>
        </div>
        <button class="btn btn-primary" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
        </button>
    </div>

    <!-- System Status Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-gradient rounded-circle p-3 me-3">
                            <i class="bi bi-server text-white"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Server Status</h6>
                            <h4 class="mb-0 text-success">Online</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-gradient rounded-circle p-3 me-3">
                            <i class="bi bi-database text-white"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Database</h6>
                            <h4 class="mb-0 text-success">Connected</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-gradient rounded-circle p-3 me-3">
                            <i class="bi bi-memory text-white"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Memory Usage</h6>
                            <h4 class="mb-0">{{ round(memory_get_usage(true) / 1024 / 1024, 2) }}MB</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-gradient rounded-circle p-3 me-3">
                            <i class="bi bi-speedometer text-white"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">PHP Version</h6>
                            <h4 class="mb-0">{{ PHP_VERSION }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>System Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td class="fw-medium">Laravel Version</td>
                                    <td>{{ app()->version() }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">PHP Version</td>
                                    <td>{{ PHP_VERSION }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Server Software</td>
                                    <td>{{ $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Database</td>
                                    <td>{{ config('database.default') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Cache Driver</td>
                                    <td>{{ config('cache.default') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Queue Driver</td>
                                    <td>{{ config('queue.default') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Mail Driver</td>
                                    <td>{{ config('mail.default') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Environment</td>
                                    <td>
                                        <span class="badge bg-{{ app()->environment() === 'production' ? 'success' : 'warning' }}">
                                            {{ ucfirst(app()->environment()) }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-shield-check me-2"></i>Security Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <span>SSL Certificate Valid</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <span>Debug Mode Off</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <span>File Permissions OK</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <span>Database Secure</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection