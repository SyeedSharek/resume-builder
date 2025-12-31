@extends('frontend.layout.app')

@section('title', __('auth.vendor_register_title'))
@section('description', __('auth.vendor_register_description'))

@section('content')
<!-- Recruiter Registration: Professional account creation for hiring managers -->
<main class="auth-main">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Side: Feature showcase for recruiters -->
            <div class="col-lg-6 d-none d-lg-flex auth-bg auth-bg-vendor">
                <div class="auth-content">
                    <div class="auth-overlay">
                        <div class="auth-brand mb-4">
                            <i class="bi bi-building-fill text-white display-4 mb-3"></i>
                            <h2 class="text-white mb-4">{{ auto_lang('auth.find_perfect_talent') }}</h2>
                            <p class="text-white-50 mb-4">{{ auto_lang('auth.vendor_hero_description') }}</p>
                        </div>

                        <!-- Feature Benefits List -->
                        <div class="feature-list feature-list-center">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-info me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.candidate_database_access') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-info me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.ai_matching_technology') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-info me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.hiring_analytics_reports') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-info me-3"></i>
                                <span class="text-white">{{ auto_lang('auth.employer_branding_tools') }}</span>
                            </div>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="auth-stats mt-5">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">500+</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.companies_hiring') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">15K+</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.positions_filled') }}</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-white fw-bold">12</h4>
                                    <small class="text-white-50">{{ auto_lang('auth.time_to_hire') }}</small>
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
                                <i class="fas fa-building text-warning"></i>
                            </div>
                            <h1 class="auth-title">Create Recruiter Account</h1>
                            <p class="auth-subtitle">Find and hire the best talent for your organization</p>
                        </div>

                        <form method="POST" action="{{ route('register.vendor.store') }}" class="auth-form">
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
                                        <input type="text" name="company_name"
                                            class="form-control @error('company_name') is-invalid @enderror"
                                            id="company_name" placeholder="Company Name"
                                            value="{{ old('company_name') }}" required>
                                        <label for="company_name">Company Name</label>
                                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="company_size"
                                            class="form-select @error('company_size') is-invalid @enderror"
                                            id="company_size">
                                            <option value="">Select Company Size</option>
                                            <option value="1-10" {{ old('company_size') == '1-10' ? 'selected' : '' }}>
                                                1-10 employees</option>
                                            <option value="11-50"
                                                {{ old('company_size') == '11-50' ? 'selected' : '' }}>11-50 employees
                                            </option>
                                            <option value="51-200"
                                                {{ old('company_size') == '51-200' ? 'selected' : '' }}>51-200 employees
                                            </option>
                                            <option value="201-500"
                                                {{ old('company_size') == '201-500' ? 'selected' : '' }}>201-500
                                                employees</option>
                                            <option value="500+" {{ old('company_size') == '500+' ? 'selected' : '' }}>
                                                500+ employees</option>
                                        </select>
                                        <label for="company_size">Company Size</label>
                                        @error('company_size')<div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="industry"
                                            class="form-control @error('industry') is-invalid @enderror" id="industry"
                                            placeholder="Industry" value="{{ old('industry') }}">
                                        <label for="industry">Industry</label>
                                        @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="url" name="website"
                                    class="form-control @error('website') is-invalid @enderror" id="website"
                                    placeholder="Company Website" value="{{ old('website') }}">
                                <label for="website">Company Website</label>
                                @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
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

                            <button type="submit" class="btn btn-warning btn-lg w-100 mb-3">
                                <i class="fas fa-handshake me-2"></i>Create Recruiter Account
                            </button>
                        </form>

                        <div class="auth-links">
                            <p class="text-center mb-3">Already have an account? <a href="{{ route('login') }}"
                                    class="text-warning">Sign In</a></p>
                            <div class="other-roles">
                                <p class="text-center text-muted mb-2">Or register as:</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('register.customer') }}"
                                        class="btn btn-outline-primary btn-sm">Job Seeker</a>
                                    <a href="{{ route('register.instructor') }}"
                                        class="btn btn-outline-success btn-sm">Instructor</a>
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
    #company_size {
        font-size: 14px;
    }

    /* Mobile responsive adjustments for select options */
    @media (max-width: 917px) {
        #company_size {
            font-size: 12px;
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>
@endpush