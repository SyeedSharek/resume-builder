@extends('backend.admin.layouts.app')

@section('title', 'Subscription Plans')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div>
            <h1 class="page-title text-white">Subscription Plans</h1>
            <p class="page-subtitle text-white">Manage pricing plans and subscription tiers</p>
        </div>
        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('admin.plans.export') }}" class="btn btn-outline-light">
                <i class="bi bi-download me-1"></i> Export
            </a>
            <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Create Plan
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm ">
            <div class="card-body text-center">
                <div class="stat-icon bg-primary mb-2">
                    <i class="bi bi-box text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['total_plans']) }}</div>
                <div class="stat-label">Total Plans</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm ">
            <div class="card-body text-center">
                <div class="stat-icon bg-success mb-2">
                    <i class="bi bi-check-circle text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['active_plans']) }}</div>
                <div class="stat-label">Active Plans</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon bg-info mb-2">
                    <i class="bi bi-gift text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['free_plans']) }}</div>
                <div class="stat-label">Free Plans</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon bg-warning mb-2">
                    <i class="bi bi-star text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['paid_plans']) }}</div>
                <div class="stat-label">Paid Plans</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm ">
            <div class="card-body text-center">
                <div class="stat-icon bg-dark mb-2">
                    <i class="bi bi-people text-white"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['total_subscriptions']) }}</div>
                <div class="stat-label">Subscriptions</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="stat-icon bg-success mb-2">
                    <i class="bi bi-currency-dollar text-white"></i>
                </div>
                <div class="stat-value">${{ number_format($stats['monthly_revenue'], 0) }}</div>
                <div class="stat-label">Monthly Revenue</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search plans..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Plans Grid -->
<div class="row g-4 mb-4">
    @forelse($plans as $plan)
    <div class="col-xl-4 col-md-6">
        <div class="card plan-card border-0 shadow-sm h-100 {{ $plan->is_popular ? 'popular-plan' : '' }}">
            @if($plan->is_popular)
            <div class="popular-badge">
                <span class="badge bg-warning text-dark">
                    <i class="bi bi-star-fill me-1"></i>Popular
                </span>
            </div>
            @endif
            
            <div class="card-header bg-transparent border-0 text-center">
                <div class="plan-icon mb-2">
                    @if($plan->is_free)
                        <i class="bi bi-gift text-success"></i>
                    @elseif($plan->slug === 'premium')
                        <i class="bi bi-star-fill text-warning"></i>
                    @elseif($plan->slug === 'enterprise')
                        <i class="bi bi-gem text-danger"></i>
                    @else
                        <i class="bi bi-box text-primary"></i>
                    @endif
                </div>
                <h5 class="plan-name">{{ $plan->name }}</h5>
                <div class="plan-price">
                    @if($plan->is_free)
                        <span class="price-amount">Free</span>
                    @else
                        <span class="price-amount">${{ number_format($plan->price, 0) }}</span>
                        <span class="price-period">/month</span>
                    @endif
                </div>
            </div>
            
            <div class="card-body">
                <p class="plan-description text-muted">{{ $plan->description }}</p>
                
                <div class="plan-features mb-3">
                    <h6 class="fw-semibold mb-2">Key Features:</h6>
                    <div class="row g-2 text-sm">
                        <div class="col-12">
                            <i class="bi bi-file-earmark-text text-primary me-1"></i>
                            {{ $plan->hasUnlimitedResumes() ? 'Unlimited' : $plan->max_resumes }} Resumes
                            @if($plan->ai_resume_builder)
                                <span class="badge bg-success ms-1">AI</span>
                            @endif
                        </div>
                        <div class="col-12">
                            <i class="bi bi-palette text-info me-1"></i>
                            {{ $plan->max_premium_templates === -1 ? 'Unlimited' : $plan->max_premium_templates }} Premium Templates
                        </div>
                        <div class="col-12">
                            <i class="bi bi-briefcase text-warning me-1"></i>
                            {{ $plan->hasUnlimitedJobApplications() ? 'Unlimited' : $plan->max_job_applications }} Job Applications
                            @if($plan->premium_job_access)
                                <span class="badge bg-warning ms-1">Premium</span>
                            @endif
                        </div>
                        <div class="col-12">
                            <i class="bi bi-book text-success me-1"></i>
                            {{ $plan->hasUnlimitedCourseEnrollments() ? 'Unlimited' : $plan->max_course_enrollments }} Course Enrollments
                            @if($plan->premium_course_access)
                                <span class="badge bg-success ms-1">Premium</span>
                            @endif
                        </div>
                        @if($plan->profile_advertising)
                        <div class="col-12">
                            <i class="bi bi-megaphone text-danger me-1"></i>
                            Profile Advertising
                        </div>
                        @endif
                        @if($plan->priority_support)
                        <div class="col-12">
                            <i class="bi bi-headset text-primary me-1"></i>
                            Priority Support
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="plan-stats">
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number">{{ $plan->subscriptions_count }}</div>
                                <div class="stat-text">Subscribers</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number">${{ number_format($plan->subscriptions_count * $plan->price, 0) }}</div>
                                <div class="stat-text">Revenue</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-transparent border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{ $plan->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($plan->status) }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Actions
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.plans.show', $plan) }}">
                                <i class="bi bi-eye me-2"></i>View Details
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.plans.edit', $plan) }}">
                                <i class="bi bi-pencil me-2"></i>Edit Plan
                            </a></li>
                            @if($plan->subscriptions_count === 0)
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete this plan?')">
                                        <i class="bi bi-trash me-2"></i>Delete
                                    </button>
                                </form>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-box display-4 text-muted mb-3"></i>
                <h5 class="text-muted">No plans found</h5>
                <p class="text-muted">Create your first subscription plan to get started</p>
                <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Create Plan
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($plans->hasPages())
<div class="d-flex justify-content-center">
    {{ $plans->appends(request()->query())->links() }}
</div>
@endif
@endsection

@push('styles')
<style>
.stat-card {
    transition: transform 0.2s ease;
    height: 100%;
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
.plan-card {
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.plan-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}
.popular-plan {
    border: 2px solid #ffc107 !important;
}
.popular-badge {
    position: absolute;
    top: -10px;
    right: 20px;
    z-index: 1;
}
.plan-icon {
    font-size: 2.5rem;
}
.plan-name {
    font-weight: 700;
    margin-bottom: 0.5rem;
}
.plan-price {
    margin-bottom: 1rem;
}
.price-amount {
    font-size: 2rem;
    font-weight: 700;
    color: #2563eb;
}
.price-period {
    font-size: 0.875rem;
    color: #6c757d;
}
.plan-description {
    font-size: 0.875rem;
    line-height: 1.5;
}
.plan-features {
    font-size: 0.875rem;
}
.stat-box {
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 6px;
}
.stat-number {
    font-weight: 700;
    color: #2563eb;
}
.stat-text {
    font-size: 0.75rem;
    color: #6c757d;
}
</style>
@endpush