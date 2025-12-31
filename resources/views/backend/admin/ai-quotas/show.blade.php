@extends('backend.admin.layouts.app')

@section('title', 'AI Quota Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="page-title-admin">AI Quota Details</h1>
                    <p class="page-subtitle-admin">View and manage quota information</p>
                </div>
                <div class="btn-group flex-wrap">
                    <a href="{{ route('admin.ai-quotas.edit', $aiQuota->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Quota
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
                        <h4 class="card-title-admin">
                            @php
                                $icons = [
                                    'request' => 'bi-arrow-repeat text-primary',
                                    'token' => 'bi-coin text-warning',
                                    'storage' => 'bi-hdd text-info',
                                    'time' => 'bi-clock text-success'
                                ];
                                $icon = $icons[$aiQuota->quota_type] ?? 'bi-gear text-secondary';
                            @endphp
                            <i class="bi {{ $icon }} me-2"></i>
                            {{ $aiQuota->name }}
                        </h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Quota Type</h6>
                                @php
                                    $typeColors = ['request' => 'primary', 'token' => 'warning', 'storage' => 'info', 'time' => 'success'];
                                    $typeColor = $typeColors[$aiQuota->quota_type] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $typeColor }} fs-6">{{ ucfirst($aiQuota->quota_type) }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <span class="badge bg-{{ $aiQuota->is_active ? 'success' : 'secondary' }} fs-6">
                                    {{ $aiQuota->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Assigned Role</h6>
                                @if($aiQuota->role)
                                    @php
                                        $roleColors = ['admin' => 'danger', 'customer' => 'primary', 'instructor' => 'success', 'vendor' => 'info'];
                                        $roleColor = $roleColors[$aiQuota->role->name] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $roleColor }} fs-6">{{ ucfirst($aiQuota->role->name) }}</span>
                                @else
                                    <span class="badge bg-secondary fs-6">All Roles</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Period</h6>
                                <span class="badge bg-info fs-6">{{ ucfirst($aiQuota->period) }}</span>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Quota Limit</h6>
                                @php
                                    $units = ['request' => 'requests', 'token' => 'tokens', 'storage' => 'MB', 'time' => 'minutes'];
                                    $unit = $units[$aiQuota->quota_type] ?? 'units';
                                @endphp
                                <div class="quota-display">
                                    <span class="fs-3 fw-bold text-primary">{{ number_format($aiQuota->limit_value) }}</span>
                                    <span class="fs-5 text-muted">{{ $unit }} / {{ $aiQuota->period }}</span>
                                </div>
                            </div>
                        </div>

                        @if($aiQuota->allow_overage)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Overage Allowed</h6>
                                <span class="badge bg-success fs-6">Yes</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Overage Cost</h6>
                                <span class="fs-5 fw-bold text-warning">${{ number_format($aiQuota->overage_cost, 4) }}</span>
                                <span class="text-muted">per {{ rtrim($unit, 's') }}</span>
                            </div>
                        </div>
                        @else
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Overage Policy</h6>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    Overage not allowed - requests will be blocked when limit is reached
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Quota Information</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="info-item mb-3">
                            <small class="text-muted">Created Date</small>
                            <div class="fw-bold">{{ $aiQuota->created_at ? $aiQuota->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Last Updated</small>
                            <div class="fw-bold">{{ $aiQuota->updated_at ? $aiQuota->updated_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Quota ID</small>
                            <div class="fw-bold">#{{ $aiQuota->id }}</div>
                        </div>
                    </div>
                </div>

                <div class="card card-admin mt-4">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Quick Actions</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="d-grid gap-2">
                            @if($aiQuota->is_active)
                                <form method="POST" action="{{ route('admin.ai-quotas.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="quota_ids[]" value="{{ $aiQuota->id }}">
                                    <button type="submit" class="btn btn-outline-warning w-100" onclick="return confirm('Deactivate this quota?')">
                                        <i class="bi bi-pause-circle"></i> Deactivate Quota
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.ai-quotas.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="activate">
                                    <input type="hidden" name="quota_ids[]" value="{{ $aiQuota->id }}">
                                    <button type="submit" class="btn btn-outline-success w-100" onclick="return confirm('Activate this quota?')">
                                        <i class="bi bi-play-circle"></i> Activate Quota
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('admin.ai-quotas.edit', $aiQuota->id) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit Details
                            </a>
                            
                            <form method="POST" action="{{ route('admin.ai-quotas.destroy', $aiQuota->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to delete this quota? This action cannot be undone.')">
                                    <i class="bi bi-trash"></i> Delete Quota
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle form submissions with confirmation
    const forms = document.querySelectorAll('form[method="POST"]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = form.querySelector('button[type="submit"]');
            if (button && button.onclick) {
                // Let the onclick handler manage confirmation
                return;
            }
        });
    });
});
</script>
@endpush