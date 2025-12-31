@extends('frontend.layout.app')

@section('title', 'Current Subscription')
@section('description', 'View your current subscription details and usage')

@push('styles')
<style>
.subscription-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.subscription-card {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.plan-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 40px;
    margin-bottom: 40px;
    text-align: center;
}

.plan-name {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 15px;
}

.plan-price {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 10px;
}

.plan-description {
    font-size: 18px;
    opacity: 0.9;
    margin-bottom: 30px;
}

.plan-status {
    display: inline-block;
    padding: 10px 20px;
    background: rgba(255,255,255,0.2);
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
}

.subscription-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.detail-card {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
}

.detail-icon {
    font-size: 40px;
    color: #667eea;
    margin-bottom: 15px;
}

.detail-value {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 8px;
}

.detail-label {
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
}

.usage-section {
    margin-bottom: 40px;
}

.usage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.usage-card {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 25px;
}

.usage-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 15px;
}

.usage-title {
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.usage-count {
    font-size: 18px;
    font-weight: 700;
    color: #667eea;
}

.usage-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 10px;
}

.usage-progress {
    height: 100%;
    background: linear-gradient(90deg, #28a745, #20c997);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.usage-progress.warning {
    background: linear-gradient(90deg, #ffc107, #fd7e14);
}

.usage-progress.danger {
    background: linear-gradient(90deg, #dc3545, #e83e8c);
}

.usage-text {
    font-size: 14px;
    color: #6c757d;
}

.features-section {
    margin-bottom: 40px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.feature-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.feature-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 16px;
}

.feature-available {
    background: #d4edda;
    color: #155724;
}

.feature-unavailable {
    background: #f8d7da;
    color: #721c24;
}

.feature-text {
    font-weight: 600;
    color: #2c3e50;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    color: white;
}

.btn-danger {
    background: #dc3545;
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.btn-outline {
    background: transparent;
    border: 2px solid #667eea;
    color: #667eea;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
}

.renewal-info {
    background: #e8f4fd;
    border-left: 4px solid #667eea;
    padding: 20px;
    border-radius: 0 10px 10px 0;
    margin-bottom: 30px;
}

.renewal-info h5 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.renewal-info p {
    margin: 0;
    color: #495057;
}
</style>
@endpush

@section('content')
<section class="subscription-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="subscription-card">
                    <!-- Plan Header -->
                    <div class="plan-header">
                        <h1 class="plan-name">{{ $subscription->plan->name }}</h1>
                        <div class="plan-price">${{ number_format($subscription->plan->price, 0) }}<span style="font-size: 18px;">/month</span></div>
                        <p class="plan-description">{{ $subscription->plan->description }}</p>
                        <span class="plan-status">{{ ucfirst($subscription->status) }}</span>
                    </div>

                    <!-- Subscription Details -->
                    <div class="subscription-details">
                        <div class="detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="detail-value">{{ $subscription->start_date->format('M d, Y') }}</div>
                            <div class="detail-label">Started On</div>
                        </div>
                        
                        <div class="detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <div class="detail-value">{{ $subscription->end_date->format('M d, Y') }}</div>
                            <div class="detail-label">Expires On</div>
                        </div>
                        
                        <div class="detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="detail-value">{{ $subscription->daysRemaining() }}</div>
                            <div class="detail-label">Days Remaining</div>
                        </div>
                        
                        <div class="detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <div class="detail-value">${{ $subscription->order ? number_format($subscription->order->total, 2) : '0.00' }}</div>
                            <div class="detail-label">Amount Paid</div>
                        </div>
                    </div>

                    <!-- Renewal Information -->
                    @if($subscription->isActive())
                    <div class="renewal-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Renewal Information</h5>
                        <p>
                            @if($subscription->auto_renew)
                                Your subscription will automatically renew on {{ $subscription->end_date->format('M d, Y') }} for ${{ number_format($subscription->plan->price, 2) }}.
                            @else
                                Your subscription will expire on {{ $subscription->end_date->format('M d, Y') }}. Enable auto-renewal to continue enjoying premium features.
                            @endif
                        </p>
                    </div>
                    @endif

                    <!-- Usage Section -->
                    @if($usage)
                    <div class="usage-section">
                        <h3 class="mb-4">Usage This Month</h3>
                        <div class="usage-grid">
                            @if($subscription->plan->max_resumes != -1)
                            <div class="usage-card">
                                <div class="usage-header">
                                    <h5 class="usage-title">Resumes Created</h5>
                                    <span class="usage-count">{{ $usage->resumes_used }}/{{ $subscription->plan->max_resumes }}</span>
                                </div>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->resumes_used / $subscription->plan->max_resumes) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                                <div class="usage-text">
                                    {{ $subscription->plan->max_resumes - $usage->resumes_used }} remaining
                                </div>
                            </div>
                            @endif

                            @if($subscription->plan->max_job_applications != -1)
                            <div class="usage-card">
                                <div class="usage-header">
                                    <h5 class="usage-title">Job Applications</h5>
                                    <span class="usage-count">{{ $usage->job_applications_used }}/{{ $subscription->plan->max_job_applications }}</span>
                                </div>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->job_applications_used / $subscription->plan->max_job_applications) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                                <div class="usage-text">
                                    {{ $subscription->plan->max_job_applications - $usage->job_applications_used }} remaining
                                </div>
                            </div>
                            @endif

                            @if($subscription->plan->max_course_enrollments != -1)
                            <div class="usage-card">
                                <div class="usage-header">
                                    <h5 class="usage-title">Course Enrollments</h5>
                                    <span class="usage-count">{{ $usage->course_enrollments_used }}/{{ $subscription->plan->max_course_enrollments }}</span>
                                </div>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->course_enrollments_used / $subscription->plan->max_course_enrollments) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                                <div class="usage-text">
                                    {{ $subscription->plan->max_course_enrollments - $usage->course_enrollments_used }} remaining
                                </div>
                            </div>
                            @endif

                            @if($subscription->plan->free_premium_courses > 0)
                            <div class="usage-card">
                                <div class="usage-header">
                                    <h5 class="usage-title">Premium Courses</h5>
                                    <span class="usage-count">{{ $usage->premium_courses_used }}/{{ $subscription->plan->free_premium_courses }}</span>
                                </div>
                                <div class="usage-bar">
                                    @php
                                        $percentage = ($usage->premium_courses_used / $subscription->plan->free_premium_courses) * 100;
                                        $class = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : '');
                                    @endphp
                                    <div class="usage-progress {{ $class }}" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                                <div class="usage-text">
                                    {{ $subscription->plan->free_premium_courses - $usage->premium_courses_used }} remaining
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Features Section -->
                    <div class="features-section">
                        <h3 class="mb-4">Plan Features</h3>
                        <div class="features-grid">
                            <div class="feature-item">
                                <div class="feature-icon feature-available">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="feature-text">
                                    @if($subscription->plan->max_resumes == -1)
                                        Unlimited Resumes
                                    @else
                                        {{ $subscription->plan->max_resumes }} Resume(s)
                                    @endif
                                </span>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon {{ $subscription->plan->ai_resume_builder ? 'feature-available' : 'feature-unavailable' }}">
                                    <i class="fas fa-{{ $subscription->plan->ai_resume_builder ? 'check' : 'times' }}"></i>
                                </div>
                                <span class="feature-text">AI Resume Builder</span>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon feature-available">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="feature-text">
                                    @if($subscription->plan->max_premium_templates == -1)
                                        Unlimited Premium Templates
                                    @elseif($subscription->plan->max_premium_templates > 0)
                                        {{ $subscription->plan->max_premium_templates }} Premium Template(s)
                                    @else
                                        Basic Templates Only
                                    @endif
                                </span>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon {{ $subscription->plan->premium_job_access ? 'feature-available' : 'feature-unavailable' }}">
                                    <i class="fas fa-{{ $subscription->plan->premium_job_access ? 'check' : 'times' }}"></i>
                                </div>
                                <span class="feature-text">Premium Job Access</span>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon {{ $subscription->plan->profile_advertising ? 'feature-available' : 'feature-unavailable' }}">
                                    <i class="fas fa-{{ $subscription->plan->profile_advertising ? 'check' : 'times' }}"></i>
                                </div>
                                <span class="feature-text">Profile Advertising</span>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon {{ $subscription->plan->priority_support ? 'feature-available' : 'feature-unavailable' }}">
                                    <i class="fas fa-{{ $subscription->plan->priority_support ? 'check' : 'times' }}"></i>
                                </div>
                                <span class="feature-text">Priority Support</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="{{ route('pricing.index') }}" class="btn-primary">
                            <i class="fas fa-arrow-up me-2"></i>Upgrade Plan
                        </a>
                        
                        <a href="{{ route('customer.subscriptions.invoices') }}" class="btn-outline">
                            <i class="fas fa-file-invoice me-2"></i>View Invoices
                        </a>
                        
                        <a href="{{ route('customer.payments.history') }}" class="btn-outline">
                            <i class="fas fa-history me-2"></i>Payment History
                        </a>
                        
                        @if($subscription->status === 'active')
                        <form action="{{ route('customer.subscriptions.cancel') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to cancel your subscription? You will lose access to premium features at the end of your billing period.')">
                                <i class="fas fa-times me-2"></i>Cancel Subscription
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection