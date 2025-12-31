@extends('frontend.layout.app')

@section('title', 'Choose Your Plan')
@section('description', 'Select the perfect plan for your career growth')

@push('styles')
<style>
.pricing-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.pricing-card {
    background: white;
    border-radius: 20px;
    padding: 40px 30px;
    margin-bottom: 30px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    color: #333;
}

.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
}

.pricing-card.popular {
    /* Popular styling moved to active state */
}

.popular-badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: #ff6b6b;
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.plan-name {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #2c3e50;
}

.plan-price {
    font-size: 48px;
    font-weight: 800;
    color: #667eea;
    margin-bottom: 5px;
}

.plan-price .currency {
    font-size: 24px;
    vertical-align: top;
}

.plan-price .period {
    font-size: 16px;
    color: #7f8c8d;
    font-weight: 400;
}

.plan-description {
    color: #7f8c8d;
    margin-bottom: 30px;
    font-size: 16px;
}

.features-list {
    list-style: none;
    padding: 0;
    margin-bottom: 40px;
}

.features-list li {
    padding: 12px 0;
    border-bottom: 1px solid #ecf0f1;
    display: flex;
    align-items: center;
}

.features-list li:last-child {
    border-bottom: none;
}

.features-list li i {
    color: #27ae60;
    margin-right: 12px;
    font-size: 16px;
}

.features-list li.unavailable {
    color: #bdc3c7;
}

.features-list li.unavailable i {
    color: #e74c3c;
}

.select-plan-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.select-plan-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.select-plan-btn.current-plan {
    background: #95a5a6;
    cursor: not-allowed;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-title {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 20px;
}

.section-subtitle {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.free-badge {
    background: #27ae60;
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 10px;
}

/* Active state for pricing cards */
.pricing-card.active {
    border: 3px solid #ff6b6b;
    box-shadow: 0 20px 60px rgba(255, 107, 107, 0.3);
    transform: translateY(-5px) scale(1.05);
}
</style>
@endpush

@section('content')
<section class="pricing-section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title">Choose Your Perfect Plan</h1>
            <p class="section-subtitle">Unlock your career potential with our comprehensive resume building and job
                search tools</p>
        </div>

        <div class="row justify-content-center">
            @foreach($plans as $plan)
            <div class="col-lg-4 col-md-6">
                <div class="pricing-card {{ $plan->is_popular ? 'popular' : '' }}">
                    @if($plan->is_popular)
                    <div class="popular-badge">Most Popular</div>
                    @endif

                    <div class="text-center">
                        <h3 class="plan-name">
                            {{ $plan->name }}
                            @if($plan->is_free)
                            <span class="free-badge">FREE</span>
                            @endif
                        </h3>

                        <div class="plan-price">
                            <span class="currency">$</span>{{ number_format($plan->price, 0) }}
                            <span class="period">/month</span>
                        </div>

                        <p class="plan-description">{{ $plan->description }}</p>
                    </div>

                    <ul class="features-list">
                        <li>
                            <i class="fas fa-check"></i>
                            @if($plan->max_resumes == -1)
                            Unlimited Resumes
                            @else
                            {{ $plan->max_resumes }} Resume{{ $plan->max_resumes > 1 ? 's' : '' }}
                            @endif
                        </li>

                        <li class="{{ $plan->ai_resume_builder ? '' : 'unavailable' }}">
                            <i class="fas fa-{{ $plan->ai_resume_builder ? 'check' : 'times' }}"></i>
                            AI Resume Builder
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            @if($plan->max_premium_templates == -1)
                            Unlimited Premium Templates
                            @elseif($plan->max_premium_templates > 0)
                            {{ $plan->max_premium_templates }} Premium
                            Template{{ $plan->max_premium_templates > 1 ? 's' : '' }}
                            @else
                            Basic Templates Only
                            @endif
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            @if($plan->max_job_applications == -1)
                            Unlimited Job Applications
                            @else
                            {{ $plan->max_job_applications }} Job
                            Application{{ $plan->max_job_applications > 1 ? 's' : '' }}
                            @endif
                        </li>

                        <li class="{{ $plan->premium_job_access ? '' : 'unavailable' }}">
                            <i class="fas fa-{{ $plan->premium_job_access ? 'check' : 'times' }}"></i>
                            Premium Job Access
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            @if($plan->max_course_enrollments == -1)
                            Unlimited Course Enrollments
                            @else
                            {{ $plan->max_course_enrollments }} Course
                            Enrollment{{ $plan->max_course_enrollments > 1 ? 's' : '' }}
                            @endif
                        </li>

                        @if($plan->free_premium_courses > 0)
                        <li>
                            <i class="fas fa-check"></i>
                            {{ $plan->free_premium_courses }} Free Premium
                            Course{{ $plan->free_premium_courses > 1 ? 's' : '' }}
                        </li>
                        @endif

                        <li class="{{ $plan->profile_advertising ? '' : 'unavailable' }}">
                            <i class="fas fa-{{ $plan->profile_advertising ? 'check' : 'times' }}"></i>
                            Profile Advertising
                        </li>

                        <li class="{{ $plan->priority_support ? '' : 'unavailable' }}">
                            <i class="fas fa-{{ $plan->priority_support ? 'check' : 'times' }}"></i>
                            Priority Support
                        </li>
                    </ul>

                    <form action="{{ route('pricing.select') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <button type="submit" class="select-plan-btn">
                            @if($plan->is_free)
                            Get Started Free
                            @else
                            Choose {{ $plan->name }}
                            @endif
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <p style="opacity: 0.8;">
                <i class="fas fa-shield-alt"></i>
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const pricingCards = document.querySelectorAll('.pricing-card');

    // Set popular card as active by default
    const popularCard = document.querySelector('.pricing-card.popular');
    if (popularCard) {
        popularCard.classList.add('active');
    }

    pricingCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove active class from all cards
            pricingCards.forEach(c => c.classList.remove('active'));
            // Add active class to clicked card
            this.classList.add('active');
        });
    });
});
</script>
@endpush