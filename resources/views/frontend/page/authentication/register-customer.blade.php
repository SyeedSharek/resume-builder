@extends('frontend.layout.app')

@section('title', __('auth.customer_register_title'))
@section('description', __('auth.customer_register_description'))

@section('content')
<!-- Job Seeker Registration: Professional account creation with enhanced UX -->
<main class="auth-main">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Side: Feature showcase and branding (Desktop only) -->
            <div class="col-lg-6 d-none d-lg-flex auth-bg auth-bg-customer">
                <div class="auth-content">
                    <div class="auth-overlay">
                        <div class="auth-brand mb-4">
                            <i class="bi bi-briefcase-fill text-white display-4 mb-3"></i>
                            <h2 class="text-white mb-4">{{ auto_lang('auth.start_career_journey') }}</h2>
                            <p class="text-white-50 mb-4">{{ auto_lang('auth.customer_hero_description') }}</p>
                        </div>

                        <!-- Feature Benefits List -->
                        <div class="feature-list feature-list-center">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.ai_resume_builder') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.ats_optimized_templates') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.job_matching_algorithm') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.skill_development_courses') }}</span>
                            </div>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="auth-stats mt-5">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">50K+</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.active_users') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">95%</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.success_rate') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">24/7</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.support') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Registration form -->
            <div class="col-lg-6 d-flex align-items-center" style="padding: 0px;">
                <div class="auth-form-container w-100">
                    <div class="auth-form-wrapper">
                        <!-- Form Header -->
                        <div class="text-center mb-4">
                            <div class="auth-icon mb-3">
                                <i class="bi bi-person-plus-fill text-primary"></i>
                            </div>
                            <h1 class="auth-title">{{ auto_lang('auth.create_job_seeker_account') }}</h1>
                            <p class="auth-subtitle">{{ auto_lang('auth.job_seeker_subtitle') }}</p>
                        </div>

                        <!-- Registration Form -->
                        <form method="POST" action="{{ route('register.customer.store') }}" class="auth-form"
                            id="customerRegisterForm">
                            @csrf

                            <!-- Personal Information Section -->
                            <div class="form-section mb-4">
                                <h6 class="form-section-title mb-3">{{ auto_lang('auth.personal_information') }}</h6>

                                <div class="form-floating mb-3">
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="{{ auto_lang('auth.full_name') }}" value="{{ old('name') }}"
                                        required>
                                    <label for="name">{{ auto_lang('auth.full_name') }}</label>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror" id="email"
                                        placeholder="{{ auto_lang('auth.email_address') }}" value="{{ old('email') }}"
                                        required>
                                    <label for="email">{{ auto_lang('auth.email_address') }}</label>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="tel" name="phone"
                                                class="form-control @error('phone') is-invalid @enderror" id="phone"
                                                placeholder="{{ auto_lang('auth.phone_number') }}"
                                                value="{{ old('phone') }}">
                                            <label for="phone">{{ auto_lang('auth.phone_number') }}</label>
                                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" name="location"
                                                class="form-control @error('location') is-invalid @enderror"
                                                id="location" placeholder="{{ auto_lang('auth.location') }}"
                                                value="{{ old('location') }}">
                                            <label for="location">{{ auto_lang('auth.location') }}</label>
                                            @error('location')<div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Section -->
                            <div class="form-section mb-4">
                                <h6 class="form-section-title mb-3">{{ auto_lang('auth.account_security') }}</h6>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="password" placeholder="{{ auto_lang('auth.password') }}" required>
                                            <label for="password">{{ auto_lang('auth.password') }}</label>
                                            @error('password')<div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="password-strength mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="password" name="password_confirmation" class="form-control"
                                                id="password_confirmation"
                                                placeholder="{{ auto_lang('auth.confirm_password') }}" required>
                                            <label
                                                for="password_confirmation">{{ auto_lang('auth.confirm_password') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Privacy -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    {{ auto_lang('auth.agree_to') }}
                                    <a href="#" class="text-primary">{{ auto_lang('auth.terms_of_service') }}</a>
                                    {{ auto_lang('auth.and') }}
                                    <a href="#" class="text-primary">{{ auto_lang('auth.privacy_policy') }}</a>
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-4 auth-submit-btn">
                                <span class="btn-text">
                                    <i class="bi bi-person-plus me-2"></i>{{ auto_lang('auth.create_account') }}
                                </span>
                                <span class="btn-loading d-none">
                                    <i
                                        class="bi bi-arrow-clockwise spin me-2"></i>{{ auto_lang('auth.creating_account') }}
                                </span>
                            </button>
                        </form>

                        <!-- Alternative Actions -->
                        <div class="auth-links">
                            <div class="text-center mb-4">
                                <p class="mb-0">{{ auto_lang('auth.already_have_account') }}
                                    <a href="{{ route('login') }}"
                                        class="text-primary fw-semibold">{{ auto_lang('auth.sign_in') }}</a>
                                </p>
                            </div>

                            <div class="other-roles text-center">
                                <p class="text-muted mb-3">{{ auto_lang('auth.or_register_as') }}</p>
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <a href="{{ route('register.instructor') }}"
                                        class="btn btn-outline-success btn-sm px-3">
                                        <i class="bi bi-mortarboard me-1"></i>{{ auto_lang('auth.instructor') }}
                                    </a>
                                    <a href="{{ route('register.vendor') }}" class="btn btn-outline-info btn-sm px-3">
                                        <i class="bi bi-building me-1"></i>{{ auto_lang('auth.recruiter') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('styles')
<style>
</style>
@endpush