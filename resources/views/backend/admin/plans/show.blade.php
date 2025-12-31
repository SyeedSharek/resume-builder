@extends('backend.admin.layouts.app')

@section('title', 'Plan Details')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
        <div class="text-center text-md-start">
            <h1 class="page-title text-white">{{ $plan->name }} Plan</h1>
            <p class="page-subtitle text-white">Detailed view of subscription plan and metrics</p>
        </div>
        <div class="d-flex gap-2 w-auto">
            <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i>Edit Plan
            </a>
            <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-1"></i>Back to Plans
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Plan Overview -->
    <div class="col-lg-8">
        <div class="card mb-2">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Plan Overview</h5>
                    <div class="d-flex gap-2">
                        @if($plan->is_popular)
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-star-fill me-1"></i>Popular
                            </span>
                        @endif
                        <span class="badge bg-{{ $plan->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($plan->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="plan-info">
                            <div class="plan-icon mb-3">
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
                            <h3 class="plan-name">{{ $plan->name }}</h3>
                            <div class="plan-price mb-3">
                                @if($plan->is_free)
                                    <span class="price-amount">Free</span>
                                @else
                                    <span class="price-amount">${{ number_format($plan->price, 0) }}</span>
                                    <span class="price-period">/{{ $plan->billing_cycle }}</span>
                                @endif
                            </div>
                            <p class="plan-description">{{ $plan->description }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="plan-metrics">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="metric-card">
                                        <div class="metric-value">{{ $metrics['active_subscriptions'] }}</div>
                                        <div class="metric-label">Active Subscribers</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="metric-card">
                                        <div class="metric-value">${{ number_format($metrics['total_revenue'], 0) }}</div>
                                        <div class="metric-label">Total Revenue</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="metric-card">
                                        <div class="metric-value">{{ $plan->duration_days }}</div>
                                        <div class="metric-label">Duration (Days)</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="metric-card">
                                        <div class="metric-value">{{ $plan->created_at->format('M Y') }}</div>
                                        <div class="metric-label">Created</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Features -->
        <div class="card mb-2">
            <div class="card-header">
                <h5 class="card-title mb-0">Plan Features & Limits</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Resume Features -->
                    <div class="col-md-4">
                        <div class="feature-section">
                            <h6 class="feature-title">
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>Resume Features
                            </h6>
                            <ul class="feature-list">
                                <li>
                                    <strong>Max Resumes:</strong> 
                                    {{ $plan->hasUnlimitedResumes() ? 'Unlimited' : $plan->max_resumes }}
                                </li>
                                <li>
                                    <strong>AI Builder:</strong> 
                                    <span class="badge bg-{{ $plan->ai_resume_builder ? 'success' : 'secondary' }}">
                                        {{ $plan->ai_resume_builder ? 'Yes' : 'No' }}
                                    </span>
                                </li>
                                <li>
                                    <strong>Premium Templates:</strong> 
                                    {{ $plan->max_premium_templates === -1 ? 'Unlimited' : $plan->max_premium_templates }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Job Features -->
                    <div class="col-md-4">
                        <div class="feature-section">
                            <h6 class="feature-title">
                                <i class="bi bi-briefcase text-warning me-2"></i>Job Features
                            </h6>
                            <ul class="feature-list">
                                <li>
                                    <strong>Max Applications:</strong> 
                                    {{ $plan->hasUnlimitedJobApplications() ? 'Unlimited' : $plan->max_job_applications }}
                                </li>
                                <li>
                                    <strong>Premium Jobs:</strong> 
                                    <span class="badge bg-{{ $plan->premium_job_access ? 'success' : 'secondary' }}">
                                        {{ $plan->premium_job_access ? 'Yes' : 'No' }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Course Features -->
                    <div class="col-md-4">
                        <div class="feature-section">
                            <h6 class="feature-title">
                                <i class="bi bi-book text-success me-2"></i>Course Features
                            </h6>
                            <ul class="feature-list">
                                <li>
                                    <strong>Max Enrollments:</strong> 
                                    {{ $plan->hasUnlimitedCourseEnrollments() ? 'Unlimited' : $plan->max_course_enrollments }}
                                </li>
                                <li>
                                    <strong>Premium Access:</strong> 
                                    <span class="badge bg-{{ $plan->premium_course_access ? 'success' : 'secondary' }}">
                                        {{ $plan->premium_course_access ? 'Yes' : 'No' }}
                                    </span>
                                </li>
                                <li>
                                    <strong>Free Premium:</strong> 
                                    {{ $plan->free_premium_courses === -1 ? 'Unlimited' : $plan->free_premium_courses }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Enterprise Features -->
                @if($plan->profile_advertising || $plan->priority_support)
                <div class="row g-4 mt-2">
                    <div class="col-12">
                        <div class="feature-section">
                            <h6 class="feature-title">
                                <i class="bi bi-gem text-danger me-2"></i>Enterprise Features
                            </h6>
                            <div class="row">
                                @if($plan->profile_advertising)
                                <div class="col-md-6">
                                    <div class="enterprise-feature">
                                        <i class="bi bi-megaphone text-danger me-2"></i>
                                        <strong>Profile Advertising</strong>
                                        <p class="text-muted mb-0">Advertise profile to recruiters</p>
                                    </div>
                                </div>
                                @endif
                                @if($plan->priority_support)
                                <div class="col-md-6">
                                    <div class="enterprise-feature">
                                        <i class="bi bi-headset text-primary me-2"></i>
                                        <strong>Priority Support</strong>
                                        <p class="text-muted mb-0">24/7 priority customer support</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Marketing Features -->
                @if($plan->features && count($plan->features) > 0)
                <div class="row g-4 mt-2">
                    <div class="col-12">
                        <div class="feature-section">
                            <h6 class="feature-title">
                                <i class="bi bi-list-check text-info me-2"></i>Marketing Features
                            </h6>
                            <div class="row">
                                @foreach($plan->features as $feature)
                                <div class="col-md-6 mb-2">
                                    <div class="marketing-feature">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        {{ $feature }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Subscriptions -->
        @if($plan->subscriptions->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Subscriptions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plan->subscriptions->take(10) as $subscription)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $subscription->user->avatar ?? asset('assets/images/avatar/default-avatar.webp') }}" 
                                             alt="{{ $subscription->user->name }}" class="rounded-circle me-2" width="24" height="24">
                                        <div>
                                            <div class="fw-medium">{{ $subscription->user->name }}</div>
                                            <small class="text-muted">{{ $subscription->user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $subscription->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($subscription->status) }}
                                    </span>
                                </td>
                                <td>{{ $subscription->start_date->format('M d, Y') }}</td>
                                <td>{{ $subscription->end_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.subscriptions.show', $subscription) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($plan->subscriptions->count() > 10)
                <div class="text-center mt-3">
                    <a href="{{ route('admin.subscriptions.index', ['plan_id' => $plan->id]) }}" class="btn btn-outline-primary">
                        View All Subscriptions
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Plan
                    </a>
                    <a href="{{ route('admin.subscriptions.index', ['plan_id' => $plan->id]) }}" class="btn btn-outline-info">
                        <i class="bi bi-people me-1"></i>View Subscribers
                    </a>
                    @if($plan->subscriptions_count === 0)
                    <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Delete this plan?')">
                            <i class="bi bi-trash me-1"></i>Delete Plan
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Plan Settings -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Plan Settings</h5>
            </div>
            <div class="card-body">
                <div class="setting-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Free Plan</span>
                        <span class="badge bg-{{ $plan->is_free ? 'success' : 'secondary' }}">
                            {{ $plan->is_free ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Popular Plan</span>
                        <span class="badge bg-{{ $plan->is_popular ? 'warning' : 'secondary' }}">
                            {{ $plan->is_popular ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Status</span>
                        <span class="badge bg-{{ $plan->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($plan->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Statistics -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <div class="stat-item">
                    <div class="stat-label">Total Subscriptions</div>
                    <div class="stat-value">{{ $plan->subscriptions_count }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Active Subscriptions</div>
                    <div class="stat-value">{{ $metrics['active_subscriptions'] }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Monthly Revenue</div>
                    <div class="stat-value">${{ number_format($metrics['total_revenue'], 2) }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Created Date</div>
                    <div class="stat-value">{{ $plan->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.plan-icon {
    font-size: 3rem;
}
.plan-name {
    font-weight: 700;
    margin-bottom: 0.5rem;
}
.plan-price {
    margin-bottom: 1rem;
}
.price-amount {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2563eb;
}
.price-period {
    font-size: 1rem;
    color: #6c757d;
}
.metric-card {
    text-align: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}
.metric-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2563eb;
}
.metric-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 0.25rem;
}
.feature-section {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    height: 100%;
}
.feature-title {
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #dee2e6;
}
.feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.feature-list li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}
.feature-list li:last-child {
    border-bottom: none;
}
.enterprise-feature, .marketing-feature {
    padding: 0.5rem 0;
}
.setting-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}
.setting-item:last-child {
    border-bottom: none;
}
.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}
.stat-item:last-child {
    border-bottom: none;
}
.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
    flex: 1;
}
.stat-value {
    font-weight: 600;
    color: #2563eb;
}
@media (max-width: 576px) {
  .plan-name {
    font-size: 1.25rem;
  }
  .price-amount {
    font-size: 1.75rem;
  }
  .metric-value {
    font-size: 1.25rem;
  }
  .metric-card {
    padding: 0.75rem;
  }
}
</style>
@endpush