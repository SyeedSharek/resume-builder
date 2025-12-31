@extends('frontend.layout.app')

@section('title', __('register.page_title'))
@section('description', __('register.page_description'))

@section('content')
<main>
    <!-- Registration Hero Section: Professional account type selection with enhanced UI -->
    <section class="register-hero-section py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <!-- Header Section: Main title and description -->
                    <div class="text-center mb-5">
                        <div class="register-icon-wrapper mb-4">
                            <i class="bi bi-person-plus-fill display-3 text-primary"></i>
                        </div>
                        <h1 class="display-5 fw-bold mb-3">{{ auto_lang('register.choose_account_type') }}</h1>
                        <p class="lead text-muted mb-4">{{ auto_lang('register.select_description') }}</p>
                        <div class="register-benefits d-flex flex-wrap justify-content-center gap-4 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span class="small text-muted">{{ auto_lang('register.free_signup') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-shield-check text-primary me-2"></i>
                                <span class="small text-muted">{{ auto_lang('register.secure_platform') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-lightning-fill text-warning me-2"></i>
                                <span class="small text-muted">{{ auto_lang('register.instant_access') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Type Cards: Enhanced responsive card layout -->
                    <div class="row g-4 mb-5">
                        <!-- Job Seeker Card -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card register-card h-100 border-0 shadow-sm">
                                <div class="card-body p-4 text-center">
                                    <div class="register-card-icon mb-4">
                                        <div class="icon-circle bg-primary bg-opacity-10 mx-auto">
                                            <i class="bi bi-person-workspace text-primary"></i>
                                        </div>
                                    </div>
                                    <h4 class="card-title mb-3">{{ auto_lang('register.job_seeker') }}</h4>
                                    <p class="text-muted mb-4">{{ auto_lang('register.job_seeker_description') }}</p>
                                    
                                    <!-- Features List -->
                                    <ul class="list-unstyled text-start mb-4 register-features">
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.ai_resume_builder') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.job_matching') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.skill_courses') }}</small>
                                        </li>
                                    </ul>
                                    
                                    <a href="{{ route('register.customer') }}" class="btn btn-primary btn-lg w-100 register-btn">
                                        <i class="bi bi-arrow-right me-2"></i>{{ auto_lang('register.get_started') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Instructor Card -->
                        <div class="col-lg-4 col-md-6">
                            <div class="card register-card h-100 border-0 shadow-sm">
                                <div class="card-body p-4 text-center">
                                    <div class="register-card-icon mb-4">
                                        <div class="icon-circle bg-success bg-opacity-10 mx-auto">
                                            <i class="bi bi-mortarboard-fill text-success"></i>
                                        </div>
                                    </div>
                                    <h4 class="card-title mb-3">{{ auto_lang('register.instructor') }}</h4>
                                    <p class="text-muted mb-4">{{ auto_lang('register.instructor_description') }}</p>
                                    
                                    <!-- Features List -->
                                    <ul class="list-unstyled text-start mb-4 register-features">
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.create_courses') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.earn_revenue') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.student_analytics') }}</small>
                                        </li>
                                    </ul>
                                    
                                    <a href="{{ route('register.instructor') }}" class="btn btn-success btn-lg w-100 register-btn">
                                        <i class="bi bi-arrow-right me-2"></i>{{ auto_lang('register.start_teaching') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recruiter Card -->
                        <div class="col-lg-4 col-md-6 mx-auto">
                            <div class="card register-card h-100 border-0 shadow-sm">
                                <div class="card-body p-4 text-center">
                                    <div class="register-card-icon mb-4">
                                        <div class="icon-circle bg-info bg-opacity-10 mx-auto">
                                            <i class="bi bi-building-fill text-info"></i>
                                        </div>
                                    </div>
                                    <h4 class="card-title mb-3">{{ auto_lang('register.recruiter') }}</h4>
                                    <p class="text-muted mb-4">{{ auto_lang('register.recruiter_description') }}</p>
                                    
                                    <!-- Features List -->
                                    <ul class="list-unstyled text-start mb-4 register-features">
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.post_jobs') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.candidate_matching') }}</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            <small>{{ auto_lang('register.hiring_analytics') }}</small>
                                        </li>
                                    </ul>
                                    
                                    <a href="{{ route('register.vendor') }}" class="btn btn-info btn-lg w-100 register-btn">
                                        <i class="bi bi-arrow-right me-2"></i>{{ auto_lang('register.start_hiring') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Login Link Section: Alternative action for existing users -->
                    <div class="text-center">
                        <div class="register-login-prompt p-4 bg-white rounded shadow-sm">
                            <p class="mb-3 text-muted">{{ auto_lang('register.already_have_account') }}</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>{{ auto_lang('register.login_here') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Trust Indicators Section: Build confidence with social proof -->
    <section class="register-trust-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <h5 class="text-muted mb-4">{{ auto_lang('register.trusted_by') }}</h5>
                    </div>
                    <div class="row text-center">
                        <div class="col-6 col-md-3 mb-3">
                            <div class="trust-stat">
                                <h3 class="fw-bold text-primary mb-1">50K+</h3>
                                <small class="text-muted">{{ auto_lang('register.active_users') }}</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="trust-stat">
                                <h3 class="fw-bold text-success mb-1">1.2K+</h3>
                                <small class="text-muted">{{ auto_lang('register.courses_available') }}</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="trust-stat">
                                <h3 class="fw-bold text-info mb-1">5K+</h3>
                                <small class="text-muted">{{ auto_lang('register.job_postings') }}</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="trust-stat">
                                <h3 class="fw-bold text-warning mb-1">98%</h3>
                                <small class="text-muted">{{ auto_lang('register.satisfaction_rate') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
