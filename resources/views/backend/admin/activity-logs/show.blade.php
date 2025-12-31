@extends('backend.admin.layouts.app')

@section('title', 'Activity Log Details')

@section('content')
<div class="container-fluid px-4 mt-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.activity-logs.index') }}">Activity Logs</a></li>
                    <li class="breadcrumb-item active">Log #{{ $log->id }}</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Activity Log Details</h1>
            <p class="text-muted mb-0">Comprehensive view of system activity and user actions</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Logs
            </a>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Print
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <!-- Activity Overview Card -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white border-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                            <i class="bi bi-activity text-white"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0 text-white">Activity Overview</h5>
                            <small class="text-white-50">Log ID: #{{ $log->id }} • {{ $log->created_at->format('M d, Y \\a\\t h:i A') }}</small>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-white text-primary px-3 py-2">
                                <i class="bi bi-{{ $log->action === 'login' ? 'box-arrow-in-right' : ($log->action === 'logout' ? 'box-arrow-right' : 'gear') }} me-1"></i>
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Information -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-person-circle me-2 text-primary"></i>User Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="avatar-circle bg-primary bg-gradient me-3">
                            <span class="text-white fw-bold">{{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-semibold">{{ $log->user->name ?? 'System User' }}</h6>
                            <p class="text-muted mb-2 small">{{ $log->user->email ?? 'system@app.com' }}</p>
                            @if($log->user && $log->user->role)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <i class="bi bi-shield-check me-1"></i>
                                        {{ is_object($log->user->role) ? $log->user->role->name : ucfirst($log->user->role) }}
                                    </span>
                                </div>
                                @if(is_object($log->user->role) && isset($log->user->role->description))
                                    <p class="small text-muted mt-2 mb-0">{{ $log->user->role->description }}</p>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technical Details -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-gear me-2 text-success"></i>Technical Details
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted small">IP Address</span>
                                <code class="bg-light px-2 py-1 rounded">{{ $log->ip_address ?? 'N/A' }}</code>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted small">Environment</span>
                                <span class="badge bg-{{ app()->environment() === 'production' ? 'success' : 'warning' }}-subtle text-{{ app()->environment() === 'production' ? 'success' : 'warning' }} border border-{{ app()->environment() === 'production' ? 'success' : 'warning' }}-subtle">
                                    {{ ucfirst(app()->environment()) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted small">Laravel</span>
                                <code class="bg-light px-2 py-1 rounded small">v{{ app()->version() }}</code>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted small">PHP</span>
                                <code class="bg-light px-2 py-1 rounded small">v{{ PHP_VERSION }}</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-file-text me-2 text-info"></i>Activity Description
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border-start border-4 border-primary mb-0">
                        <p class="mb-0 fw-medium">{{ $log->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Agent -->
        @if($log->user_agent)
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-browser-chrome me-2 text-warning"></i>Browser Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="bg-light rounded p-3">
                        <code class="text-dark small">{{ $log->user_agent }}</code>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Properties -->
        @if($log->properties)
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-code-square me-2 text-secondary"></i>Additional Properties
                    </h6>
                </div>
                <div class="card-body">
                    <div class="bg-dark rounded p-3">
                        <pre class="text-light mb-0 small"><code>{{ is_string($log->properties) ? $log->properties : json_encode($log->properties, JSON_PRETTY_PRINT) }}</code></pre>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Timeline -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Timeline Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="bi bi-calendar-event text-primary fs-4 mb-2"></i>
                                <h6 class="mb-1">Date</h6>
                                <p class="mb-0 fw-semibold">{{ $log->created_at->format('F d, Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="bi bi-clock text-success fs-4 mb-2"></i>
                                <h6 class="mb-1">Time</h6>
                                <p class="mb-0 fw-semibold">{{ $log->created_at->format('h:i:s A') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <i class="bi bi-stopwatch text-info fs-4 mb-2"></i>
                                <h6 class="mb-1">Relative</h6>
                                <p class="mb-0 fw-semibold">{{ $log->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

@media print {
    .btn, .breadcrumb {
        display: none !important;
    }
}
</style>

@endsection