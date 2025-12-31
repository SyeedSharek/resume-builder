@extends('backend.admin.layouts.app')

@section('title', 'Subscriptions Management')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="mobile-custom">
            <h1 class="page-title text-white">Subscriptions Management</h1>
            <p class="page-subtitle text-white">Manage user subscriptions, billing, and revenue tracking</p>
        </div>
        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('admin.subscriptions.export') }}" class="btn btn-outline-light">
                <i class="bi bi-download me-1"></i> Export
            </a>
            <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Create Subscription
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-primary mb-2">
                    <i class="bi bi-credit-card text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['total']) }}</div>
                <div class="stat-label">Total Subscriptions</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-success mb-2">
                    <i class="bi bi-check-circle text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['active']) }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-danger mb-2">
                    <i class="bi bi-x-circle text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['expired']) }}</div>
                <div class="stat-label">Expired</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-warning mb-2">
                    <i class="bi bi-pause-circle text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['cancelled']) }}</div>
                <div class="stat-label">Cancelled</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-info mb-2">
                    <i class="bi bi-currency-dollar text-white"></i>
                </div>
                <div class="stat-value">${{ number_format($stats['monthly_revenue'], 0) }}</div>
                <div class="stat-label">Monthly Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-dark mb-2">
                    <i class="bi bi-graph-up text-white"></i>
                </div>
                <div class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters & Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search users or plans..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Plan</label>
                <select name="plan_id" class="form-select">
                    <option value="">All Plans</option>
                    @foreach($plans as $plan)
                    <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions -->
<div class="card">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <input type="checkbox" id="selectAll" class="form-check-input me-2">
                <label for="selectAll" class="form-check-label">Select All</label>
            </div>
            <div class="bulk-actions" style="display: none;">
                <form method="POST" action="{{ route('admin.subscriptions.bulk-action') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="subscriptions" id="selectedSubscriptions">
                    <select name="action" class="form-select form-select-sm d-inline-block w-auto me-2" required>
                        <option value="">Bulk Actions</option>
                        <option value="activate">Activate</option>
                        <option value="cancel">Cancel</option>
                        <option value="delete">Delete</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="40">
                            <input type="checkbox" class="form-check-input" id="selectAllTable">
                        </th>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Revenue</th>
                        <th>Auto Renew</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $subscription)
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input row-checkbox" value="{{ $subscription->id }}">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ $subscription->user->avatar ?? asset('assets/images/avatar/default-avatar.webp') }}"
                                     alt="{{ $subscription->user->name }}" class="rounded-circle me-2" width="32" height="32">
                                <div>
                                    <div class="fw-medium">{{ $subscription->user->name }}</div>
                                    <small class="text-muted">{{ $subscription->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <div class="fw-medium">{{ $subscription->subscriptionPlan->name }}</div>
                                <small class="text-muted">${{ number_format($subscription->subscriptionPlan->price, 2) }}/{{ $subscription->subscriptionPlan->billing_cycle }}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <div class="fw-medium">{{ $subscription->start_date->format('M d, Y') }}</div>
                                <small class="text-muted">to {{ $subscription->end_date->format('M d, Y') }}</small>
                            </div>
                            @if($subscription->status === 'active')
                            <div class="progress mt-1" style="height: 4px;">
                                @php
                                    $totalDays = $subscription->start_date->diffInDays($subscription->end_date);
                                    $usedDays = $subscription->start_date->diffInDays(now());
                                    $percentage = $totalDays > 0 ? min(100, ($usedDays / $totalDays) * 100) : 0;
                                @endphp
                                <div class="progress-bar bg-primary" style="width: {{ $percentage }}%"></div>
                            </div>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'active' => 'success',
                                    'expired' => 'danger',
                                    'cancelled' => 'warning',
                                    'inactive' => 'secondary'
                                ];
                                $color = $statusColors[$subscription->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                            @if($subscription->status === 'active' && $subscription->end_date->isPast())
                                <small class="text-danger d-block">Expired</small>
                            @elseif($subscription->status === 'active')
                                <small class="text-muted d-block">{{ $subscription->end_date->diffForHumans() }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-medium">${{ number_format($subscription->subscriptionPlan->price, 2) }}</div>
                            <small class="text-success">Paid</small>
                        </td>
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" {{ $subscription->auto_renew ? 'checked' : '' }} disabled>
                                <label class="form-check-label">
                                    {{ $subscription->auto_renew ? 'Yes' : 'No' }}
                                </label>
                            </div>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.subscriptions.show', $subscription) }}">
                                        <i class="bi bi-eye me-2"></i>View Details
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.subscriptions.edit', $subscription) }}">
                                        <i class="bi bi-pencil me-2"></i>Edit
                                    </a></li>
                                    @if($subscription->status === 'active')
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-warning" onclick="return confirm('Cancel this subscription?')">
                                                <i class="bi bi-pause-circle me-2"></i>Cancel
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.subscriptions.renew', $subscription) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Renew
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.subscriptions.destroy', $subscription) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete this subscription?')">
                                                <i class="bi bi-trash me-2"></i>Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-credit-card display-4 text-muted mb-3"></i>
                                <h5 class="text-muted">No subscriptions found</h5>
                                <p class="text-muted">Create your first subscription to get started</p>
                                <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-2"></i>Create Subscription
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subscriptions->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $subscriptions->firstItem() }} to {{ $subscriptions->lastItem() }} of {{ $subscriptions->total() }} results
            </div>
            {{ $subscriptions->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.stat-card {
    transition: transform 0.2s ease;
}
.stat-card:hover {
    transform: translateY(-2px);
}
.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0.5rem 0 0.25rem;
}
.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const selectAllTable = document.getElementById('selectAllTable');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');
    const bulkActions = document.querySelector('.bulk-actions');
    const selectedSubscriptions = document.getElementById('selectedSubscriptions');

    function updateBulkActions() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        if (checked.length > 0) {
            bulkActions.style.display = 'block';
            selectedSubscriptions.value = Array.from(checked).map(cb => cb.value).join(',');
        } else {
            bulkActions.style.display = 'none';
        }
    }

    selectAll.addEventListener('change', function() {
        rowCheckboxes.forEach(cb => cb.checked = this.checked);
        updateBulkActions();
    });

    selectAllTable.addEventListener('change', function() {
        rowCheckboxes.forEach(cb => cb.checked = this.checked);
        updateBulkActions();
    });

    rowCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
});
</script>
@endpush
@push('styles')
<style>
/* Ensure header action buttons are always clickable and above any overlapping elements */
.page-header {
    position: relative;
    z-index: 1000;
}
.page-header .btn {
    pointer-events: auto !important;
    position: relative;
    z-index: 1001;
}
/* Defensive: avoid tables/filters overlaying header area */
.card {
    position: relative;
    overflow-x: scroll;
}
@media (max-width: 576px) {
    .mobile-custom{
    max-width: 200px;
    justify-self: center;
    text-align: center;
    }
}
</style>
@endpush
