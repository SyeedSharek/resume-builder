@extends('backend.admin.layouts.app')

@section('title', 'User & Authentication Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-shield-lock-fill me-2"></i>User & Authentication Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.user-authentication-settings.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h5 class="mb-3">Password Policy</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_min_length" class="form-label">Minimum Password Length</label>
                                    <input type="number" class="form-control" id="password_min_length" name="password_min_length" 
                                           value="{{ $settings['password_min_length'] ?? '' }}" min="6" max="20">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="password_require_numbers" 
                                               name="password_require_numbers" value="1" 
                                               {{ ($settings['password_require_numbers'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="password_require_numbers">
                                            Require Numbers in Password
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="password_require_special_chars" 
                                               name="password_require_special_chars" value="1" 
                                               {{ ($settings['password_require_special_chars'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="password_require_special_chars">
                                            Require Special Characters
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">Authentication Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="email_verification_required" 
                                               name="email_verification_required" value="1" 
                                               {{ ($settings['email_verification_required'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_verification_required">
                                            Email Verification Required
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="mfa_enabled" 
                                               name="mfa_enabled" value="1" 
                                               {{ ($settings['mfa_enabled'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="mfa_enabled">
                                            Multi-Factor Authentication (MFA)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">Security Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_login_attempts" class="form-label">Max Login Attempts</label>
                                    <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                                           value="{{ $settings['max_login_attempts'] ?? '' }}" min="3" max="10">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lockout_duration" class="form-label">Lockout Duration (minutes)</label>
                                    <input type="number" class="form-control" id="lockout_duration" name="lockout_duration" 
                                           value="{{ $settings['lockout_duration'] ?? '' }}" min="5" max="60">
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">CAPTCHA Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="captcha_login" 
                                               name="captcha_login" value="1" 
                                               {{ ($settings['captcha_login'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="captcha_login">
                                            CAPTCHA for Login
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="captcha_registration" 
                                               name="captcha_registration" value="1" 
                                               {{ ($settings['captcha_registration'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="captcha_registration">
                                            CAPTCHA for Registration
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection