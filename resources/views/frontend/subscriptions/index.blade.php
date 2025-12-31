@extends('frontend.layout.app')

@section('title', 'My Subscriptions')
@section('description', 'Manage your subscription and view usage')

@push('styles')
<style>
.subscription-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.subscription-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.current-plan {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.plan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.plan-name {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.plan-status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-expired {
    background: #fff3cd;
    color: #856404;
}

.plan-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.detail-item {
    text-align: center;
}

.detail-value {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 5px;
}

.detail-label {
    font-size: 14px;
    opacity: 0.8;
}

.usage-section {
    margin-top: 30px;
}

.usage-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.usage-item:last-child {
    border-bottom: none;
}

.usage-bar {
    width: 200px;
    height: 8px;
    background: rgba(255,255,255,0.2);
    border-radius: 4px;
    overflow: hidden;
    margin-left: 15px;
}

.usage-progress {
    height: 100%;
    background: #28a745;
    border-radius: 4px;
    transition: width 0.3s ease;
}

.usage-progress.warning {
    background: #ffc107;
}

.usage-progress.danger {
    background: #dc3545;
}

.no-subscription {
    text-align: center;
    padding: 60px 30px;
}

.no-subscription-icon {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 30px;
}

.recent-orders {
    margin-top: 40px;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 15px;
}

.order-info h6 {
    margin: 0 0 5px 0;
    font-weight: 600;
}

.order-info small {
    color: #6c757d;
}

.order-amount {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
}

.btn-cancel {
    background: #dc3545;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #c82333;
    transform: translateY(-1px);
}

.btn-upgrade {
    background: #28a745;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-upgrade:hover {
    background: #218838;
    color: white;
    transform: translateY(-1px);
}
</style>
@endpush

@section('content')
<section class="subscription-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">My Subscriptions</h1>
            </div>
        </div>

        @if($currentSubscription)
        <div class="row">
            <div class="col-lg-8">
                <div class="subscription-card current-plan">
                    <div class="plan-header">
                        <h2 class="plan-name">{{ $currentSubscription->plan->name ?? 'N/a' }}</h2>
                        <span class="plan-status status-{{ $currentSubscription->status }}">
                            {{ ucfirst($currentSubscription->status) }}
                        </span>
                    </div>

                    <div class="plan-details">
                        <div class="detail-item">
                            <div class="detail-value">${{ number_format($currentSubscription->plan->price, 0) }}</div>
                            <div class="detail-label">Monthly Price</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">{{ $currentSubscription->daysRemaining() }}</div>
                            <div class="detail-label">Days Remaining</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">{{ $currentSubscription->end_date->format('M d, Y') }}</div>
                            <div class="detail-label">Expires On</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">{{ $currentSubscription->created_at->format('M d, Y') }}</div>
                            <div class="detail-label">Started On</div>
                        </div>
                    </div>

                    @if($usage)
                    <div class="usage-section">
                        <h4 class="mb-3">Usage This Month</h4>

                        @if($currentSubscription->plan->max_resumes != -1)
                        <div class="usage-item">
                            <span>Resumes Created</span>
                            <div class="d-flex align-items-center">
                                <span class="me-2">{{ $usage->resumes_used }}/{{ $currentSubscription->plan->max_resumes }}</span>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->resumes_used / $currentSubscription->plan->max_resumes) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($currentSubscription->plan->ai_resume_builder)
                        <div class="usage-item">
                            <span>AI Resumes Used</span>
                            <div class="d-flex align-items-center">
                                <span class="me-2">{{ $usage->ai_resumes_used }}</span>
                                <div class="usage-bar">
                                    <div class="usage-progress" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($currentSubscription->plan->max_job_applications != -1)
                        <div class="usage-item">
                            <span>Job Applications</span>
                            <div class="d-flex align-items-center">
                                <span class="me-2">{{ $usage->job_applications_used }}/{{ $currentSubscription->plan->max_job_applications }}</span>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->job_applications_used / $currentSubscription->plan->max_job_applications) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($currentSubscription->plan->max_course_enrollments != -1)
                        <div class="usage-item">
                            <span>Course Enrollments</span>
                            <div class="d-flex align-items-center">
                                <span class="me-2">{{ $usage->course_enrollments_used }}/{{ $currentSubscription->plan->max_course_enrollments }}</span>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->course_enrollments_used / $currentSubscription->plan->max_course_enrollments) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="mt-4 pt-4 border-top">
                        <div class="d-flex gap-3">
                            <a href="{{ route('pricing.index') }}" class="btn-upgrade">
                                <i class="fas fa-arrow-up me-2"></i>Upgrade Plan
                            </a>

                            @if($currentSubscription->status === 'active')
                            <form action="{{ route('customer.subscriptions.cancel') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel your subscription?')">
                                    <i class="fas fa-times me-2"></i>Cancel Subscription
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="subscription-card">
                    <h4 class="mb-3">Quick Actions</h4>
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer.subscriptions.current') }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-2"></i>View Details
                        </a>
                        <a href="{{ route('customer.subscriptions.invoices') }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-invoice me-2"></i>Download Invoices
                        </a>
                        <a href="{{ route('customer.payments.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-history me-2"></i>Payment History
                        </a>
                        <a href="{{ route('customer.subscriptions.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>Subscription History
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-12">
                <div class="subscription-card no-subscription">
                    <div class="no-subscription-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3>No Active Subscription</h3>
                    <p class="text-muted mb-4">You don't have an active subscription. Choose a plan to get started with premium features.</p>
                    <a href="{{ route('pricing.index') }}" class="btn-upgrade">
                        <i class="fas fa-rocket me-2"></i>Choose a Plan
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if($recentOrders->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <div class="subscription-card">
                    <h4 class="mb-4">Recent Orders</h4>
                    @foreach($recentOrders as $order)
                    <div class="order-item">
                        <div class="order-info">
                            <h6>{{ $order->plan->name ?? 'N/a' }} - {{ $order->order_number }}</h6>
                            <small>{{ $order->created_at->format('M d, Y \a\t h:i A') }}</small>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                            <div class="order-amount">${{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>
                    @endforeach

                    <div class="text-center mt-3">
                        <a href="{{ route('customer.payments.history') }}" class="btn btn-outline-primary">
                            View All Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
