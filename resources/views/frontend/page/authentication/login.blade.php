@extends('frontend.layout.app')

@section('content')

<main class="auth-main">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex auth-bg login-bg">
                <div class="auth-content">
                    <div class="auth-overlay">
                        <h2 class="text-white mb-4">{{ auto_lang('auth.welcome_back') }}</h2>
                        <p class="text-white-50 mb-4">{{ auto_lang('auth.login_description') }}</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span class="text-white">{{ auto_lang('auth.access_dashboard') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span class="text-white">{{ auto_lang('auth.manage_profile') }}</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                <span class="text-white">{{ auto_lang('auth.track_progress') }}</span>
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
                                <i class="fas fa-sign-in-alt text-primary"></i>
                            </div>
                            <h1 class="auth-title">{{ auto_lang('auth.sign_in') }}</h1>
                            <p class="auth-subtitle">{{ auto_lang('auth.sign_in_subtitle') }}</p>
                        </div>

                        <form method="POST" action="{{ route('user_login') }}" class="auth-form">
                            @csrf

                            <div class="form-floating mb-3">
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" id="email"
                                    placeholder="{{ auto_lang('auth.email_address') }}"
                                    value="{{ old('email', 'wrappernetwork@gmail.com') }}" required>
                                <label for="email">{{ auto_lang('auth.email_address') }}</label>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" id="password"
                                    placeholder="{{ auto_lang('auth.password') }}" value="password" required>
                                <label for="password">{{ auto_lang('auth.password') }}</label>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label"
                                        for="remember">{{ auto_lang('auth.remember_me') }}</label>
                                </div>
                                <a href="{{ route('forget_email') }}"
                                    class="text-primary">{{ auto_lang('auth.forgot_password') }}</a>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-4">
                                <i class="fas fa-sign-in-alt me-2"></i>{{ auto_lang('auth.sign_in') }}
                            </button>
                        </form>

                        <!-- Demo Login Section -->
                        <div class="demo-section mb-4">
                            <div class="demo-header text-center mb-3">
                                <span class="demo-badge">{{ auto_lang('auth.demo_accounts') }}</span>
                                <p class="text-muted small mb-0">{{ auto_lang('auth.demo_click_info') }}</p>
                            </div>
                            <div class="demo-buttons">
                                <button type="button" class="demo-btn admin-demo" data-email="wrappernetwork@gmail.com"
                                    data-password="password">
                                    <i class="fas fa-crown"></i>
                                    <span>{{ auto_lang('roles.admin') }}</span>
                                    <small>{{ auto_lang('auth.demo.admin_desc') }}</small>
                                </button>
                                <button type="button" class="demo-btn customer-demo" data-email="customer1@example.com"
                                    data-password="password">
                                    <i class="fas fa-user"></i>
                                    <span>{{ auto_lang('roles.job_seeker') }}</span>
                                    <small>{{ auto_lang('auth.demo.customer_desc') }}</small>
                                </button>
                                <button type="button" class="demo-btn instructor-demo"
                                    data-email="instructor1@example.com" data-password="password">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>{{ auto_lang('roles.instructor') }}</span>
                                    <small>{{ auto_lang('auth.demo.instructor_desc') }}</small>
                                </button>
                                <button type="button" class="demo-btn vendor-demo" data-email="vendor1@example.com"
                                    data-password="password">
                                    <i class="fas fa-building"></i>
                                    <span>{{ auto_lang('roles.recruiter') }}</span>
                                    <small>{{ auto_lang('auth.demo.vendor_desc') }}</small>
                                </button>
                            </div>
                        </div>

                        <!-- Social Login -->
                        <div class="social-login mb-4">
                            <div class="divider">
                                <span>{{ auto_lang('auth.or_continue_with') }}</span>
                            </div>
                            <div class="social-buttons">
                                <a href="#" class="social-btn google-btn">
                                    <svg width="20" height="20" viewBox="0 0 24 24">
                                        <path fill="#4285F4"
                                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                        <path fill="#34A853"
                                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                        <path fill="#FBBC05"
                                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                                        <path fill="#EA4335"
                                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                                    </svg>
                                    {{ auto_lang('auth.google') }}
                                </a>
                                <a href="#" class="social-btn facebook-btn">
                                    <i class="fab fa-facebook-f"></i>
                                    {{ auto_lang('auth.facebook') }}
                                </a>
                            </div>
                        </div>

                        <div class="auth-links text-center">
                            <p class="mb-0">{{ auto_lang('auth.no_account') }} <a href="{{ route('register') }}"
                                    class="text-primary">{{ auto_lang('auth.create_account') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>





@endsection

@push('scripts')
<script>
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const demoButtons = document.querySelectorAll('.demo-btn');

    function setActiveDemoButton() {
        const currentEmail = emailInput.value;
        demoButtons.forEach(btn => {
            if (btn.getAttribute('data-email') === currentEmail) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }

    function initializeLoginForm() {
        // Setup CSRF token for AJAX requests
        if (typeof $ !== 'undefined') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }

        demoButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const email = this.getAttribute('data-email');
                const password = this.getAttribute('data-password');

                emailInput.value = email;
                passwordInput.value = password;

                setActiveDemoButton();

                // Visual feedback
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        setActiveDemoButton();
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeLoginForm();
    });
</script>
@endpush

@push('styles')
<style>
    .auth-main {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .login-bg {
        background: url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3') center/cover;
        position: relative;
    }

    .auth-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.65);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 3rem;
        backdrop-filter: blur(4px);
    }

    .auth-overlay h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 1rem;
    }

    .auth-overlay p {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.75);
        margin-bottom: 2rem;
        max-width: 500px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .feature-item:hover {
        transform: translateY(5px);
        background: rgba(255, 255, 255, 0.1);
    }

    .feature-item i {
        font-size: 1.2rem;
        color: #4dabf7;
        margin-right: 0.75rem;
    }

    .feature-item span {
        color: #fff;
        font-size: 0.95rem;
    }

    .auth-form-container {
        padding: 2rem;
    }

    .auth-form-wrapper {
        max-width: 500px;
        margin: 0 auto;
    }

    .auth-icon i {
        font-size: 3rem;
    }

    .auth-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .auth-subtitle {
        color: #718096;
        margin-bottom: 2rem;
    }

    .form-floating>.form-control {
        border-radius: 0.5rem;
        border: 2px solid #e2e8f0;
    }

    .form-floating>.form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .demo-section {
        background: #f8fafc;
        border-radius: 1rem;
        padding: 1.5rem;
    }

    .demo-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .demo-buttons {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }

    .demo-btn {
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .demo-btn:hover {
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }

    .demo-btn i {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .demo-btn span {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }

    .demo-btn small {
        color: #718096;
        font-size: 0.75rem;
    }

    .demo-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }

    .demo-btn.active i,
    .demo-btn.active span,
    .demo-btn.active small {
        color: white;
    }

    .admin-demo i {
        color: #f59e0b;
    }

    .customer-demo i {
        color: #3b82f6;
    }

    .instructor-demo i {
        color: #10b981;
    }

    .vendor-demo i {
        color: #f97316;
    }

    .divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 1.5rem 0;
        color: #718096;
        font-size: 0.875rem;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }

    .divider span {
        margin: 0 1rem;
        /* spacing around the text */
        background: white;
        padding: 0 0.5rem;
    }

    .social-buttons {
        display: flex;
        gap: 0.75rem;
    }

    .social-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 0.5rem;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        transition: all 0.2s;
    }

    .social-btn:hover {
        border-color: #d1d5db;
        transform: translateY(-1px);
        color: #374151;
    }

    .google-btn:hover {
        border-color: #4285F4;
    }

    .facebook-btn:hover {
        border-color: #1877F2;
    }

    @media (max-width: 991.98px) {
        .auth-main {
            background: #f8fafc;
        }

        .auth-form-container {
            padding: 1rem;
        }

        .auth-title {
            font-size: 1.5rem;
        }

        .demo-buttons {
            grid-template-columns: repeat(2, 1fr);
            ;
        }

        .demo-btn {
            padding: 0.5rem;
        }

        .demo-btn i {
            font-size: 1rem;
        }

        .demo-btn span {
            font-size: 0.9rem;
        }

        .demo-btn small {
            font-size: 0.7rem;
        }
    }
</style>
@endpush