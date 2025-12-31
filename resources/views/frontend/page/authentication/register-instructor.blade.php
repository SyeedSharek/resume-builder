@extends('frontend.layout.app')

@section('title', __('auth.instructor_register_title'))
@section('description', __('auth.instructor_register_description'))

@section('content')
<!-- Instructor Registration: Professional account creation for educators -->
<main class="auth-main">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Side: Feature showcase for instructors -->
            <div class="col-lg-6 d-none d-lg-flex auth-bg auth-bg-instructor">
                <div class="auth-content">
                    <div class="auth-overlay">
                        <div class="auth-brand mb-4">
                            <i class="bi bi-mortarboard-fill text-white display-4 mb-3"></i>
                            <h2 class="text-white mb-4">{{ auto_lang('auth.share_knowledge_earn') }}</h2>
                            <p class="text-white-50 mb-4">{{ auto_lang('auth.instructor_hero_description') }}</p>
                        </div>

                        <!-- Feature Benefits List -->
                        <div class="feature-list feature-list-center">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.course_creation_tools') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.revenue_sharing_program') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.student_analytics_dashboard') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.marketing_support') }}</span>
                            </div>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="auth-stats mt-5">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">1.2K+</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.courses_created') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">96%</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.student_satisfaction') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">$2.5K</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.instructor_earnings') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex align-items-center" style="padding: 0px;">
                <div class="auth-form-container w-100">
                    <div class="auth-form-wrapper">
                        <div class="text-center mb-4">
                            <div class="auth-icon mb-3">
                                <i class="fas fa-chalkboard-teacher text-success"></i>
                            </div>
                            <h1 class="auth-title">Create Instructor Account</h1>
                            <p class="auth-subtitle">Share your expertise and teach others</p>
                        </div>

                        <form method="POST" action="{{ route('register.instructor.store') }}" class="auth-form">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror" id="name"
                                            placeholder="Full Name" value="{{ old('name') }}" required>
                                        <label for="name">Full Name</label>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror" id="email"
                                            placeholder="Email Address" value="{{ old('email') }}" required>
                                        <label for="email">Email Address</label>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror" id="phone"
                                            placeholder="Phone Number" value="{{ old('phone') }}">
                                        <label for="phone">Phone Number</label>
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="number" name="experience_years"
                                            class="form-control @error('experience_years') is-invalid @enderror"
                                            id="experience_years" placeholder="Years of Experience"
                                            value="{{ old('experience_years') }}" min="0">
                                        <label for="experience_years">Years of Experience</label>
                                        @error('experience_years')<div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="expertise"
                                    class="form-control @error('expertise') is-invalid @enderror" id="expertise"
                                    placeholder="Area of Expertise" value="{{ old('expertise') }}" required>
                                <label for="expertise">Area of Expertise</label>
                                @error('expertise')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-floating mb-3">
                                <textarea name="bio" class="form-control @error('bio') is-invalid @enderror" id="bio"
                                    placeholder="Professional Bio" style="height: 100px">{{ old('bio') }}</textarea>
                                <label for="bio">Professional Bio</label>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror" id="password"
                                            placeholder="Password" required>
                                        <label for="password">Password</label>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            id="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation">Confirm Password</label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                                <i class="fas fa-graduation-cap me-2"></i>Create Instructor Account
                            </button>
                        </form>

                        <div class="auth-links">
                            <p class="text-center mb-3">Already have an account? <a href="{{ route('login') }}"
                                    class="text-success">Sign In</a></p>
                            <div class="other-roles">
                                <p class="text-center text-muted mb-2">Or register as:</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('register.customer') }}"
                                        class="btn btn-outline-primary btn-sm">Job Seeker</a>
                                    <a href="{{ route('register.vendor') }}"
                                        class="btn btn-outline-warning btn-sm">Recruiter</a>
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