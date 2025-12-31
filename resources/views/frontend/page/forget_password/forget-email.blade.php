@include('frontend.layout.header')

<main>
    <!-- =========================
    REGISTER SECTION START
    ========================== -->
    <section class="register-area section-padding ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card common-wrapper">
                        <div class="card-body">
                            <h2 class="card-title text-center">Reset your password</h2>
                            <form>
                                <div class="input-item">
                                    <label class="input-label">Email address</label>
                                    <input type="email" placeholder="jonhndoe@gmail.com">
                                </div>
                            </form>
                            <div class="theme-btn w-100">
                                <a href="{{ route('forget_otp') }}" class="">Sent OTP</a>
                            </div>
                            <div class="dividers">
                                <span>OR</span>
                            </div>
                            <div class="other-login-option">
                                <a href="#" class="google-login">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none">
                                        <g clip-path="url(#clip0_1221_80)">
                                            <path d="M20.8381 10.1868C20.8381 9.36743 20.7701 8.76949 20.6228 8.14941H11.0469V11.8477H16.6677C16.5544 12.7668 15.9425 14.1509 14.5826 15.081L14.5635 15.2048L17.5912 17.4967L17.801 17.5171C19.7275 15.7787 20.8381 13.2208 20.8381 10.1868Z" fill="#4285F4" />
                                            <path d="M11.0488 19.9312C13.8026 19.9312 16.1144 19.0453 17.803 17.5173L14.5845 15.0812C13.7233 15.6681 12.5673 16.0777 11.0488 16.0777C8.35172 16.0777 6.06258 14.3393 5.24656 11.9365L5.12695 11.9464L1.97867 14.3271L1.9375 14.439C3.61469 17.6944 7.05977 19.9312 11.0488 19.9312Z" fill="#27A376" />
                                            <path d="M5.24461 11.9363C5.0293 11.3163 4.90469 10.6518 4.90469 9.96535C4.90469 9.27878 5.0293 8.61443 5.23328 7.99435L5.22758 7.86229L2.03984 5.44336L1.93555 5.49183C1.2443 6.84275 0.847656 8.35977 0.847656 9.96535C0.847656 11.5709 1.2443 13.0879 1.93555 14.4388L5.24461 11.9363Z" fill="#FBBC05" />
                                            <path d="M11.0488 3.85336C12.964 3.85336 14.2559 4.66168 14.9925 5.33718L17.8709 2.59107C16.1031 0.985496 13.8026 0 11.0488 0C7.05976 0 3.61469 2.23672 1.9375 5.49214L5.23523 7.99466C6.06258 5.59183 8.35172 3.85336 11.0488 3.85336Z" fill="#EB4335" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1221_80">
                                                <rect width="20" height="20" fill="white" transform="translate(0.847656)" />
                                            </clipPath>
                                        </defs>
                                    </svg> Google
                                </a>
                                <a href="#" class="facebook-login">
                                    <i class="fab fa-facebook-f"></i> Facebook
                                </a>
                            </div>
                            <p class="text-center mt-3">
                                Already have an account? <a href="{{ route('login') }}">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================
    REGISTER SECTION END
    ========================== -->
</main>

@include('frontend.layout.footer')
