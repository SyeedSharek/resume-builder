@extends('backend.admin.layouts.app')

@section('title', 'Pricing Management')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div>
            <h1 class="page-title text-white">Pricing Management</h1>
            <p class="page-subtitle text-white">Manage subscription plans and pricing strategies.</p>
        </div>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Create Plan
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary">
                        <i class="bi bi-box"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-value">{{ $plans->total() }}</div>
                        <div class="stat-label">Total Plans</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-value">{{ $plans->where('status', 'active')->count() }}</div>
                        <div class="stat-label">Active Plans</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-info">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-value">{{ $plans->sum('subscriptions_count') }}</div>
                        <div class="stat-label">Total Subscribers</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ms-3">
                        <div class="stat-value">${{ number_format($plans->sum(function($plan) { return $plan->price * $plan->subscriptions_count; }), 2) }}</div>
                        <div class="stat-label">Monthly Revenue</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Pricing Plans</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Plan</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Subscribers</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td>
                            <div>
                                <div class="fw-medium">{{ $plan->name }}</div>
                                <small class="text-muted">{{ Str::limit($plan->description, 50) }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-success">${{ number_format($plan->price, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $plan->duration_days }} days</span>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $plan->subscriptions_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $plan->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($plan->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($plan->subscriptions_count == 0)
                                <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this plan?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-box display-4 text-muted mb-3"></i>
                                <h5 class="text-muted">No pricing plans found</h5>
                                <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-2"></i>Create Plan
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($plans->hasPages())
    <div class="card-footer">
        {{ $plans->links() }}
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.stat-card {
    border: none;
    box-shadow: var(--shadow-sm);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.25rem;
}

.empty-state {
    padding: 2rem;
}
</style>
@endpush