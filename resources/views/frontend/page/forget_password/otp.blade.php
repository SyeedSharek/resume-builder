@include('frontend.layout.header')


<main>
    <!-- =========================
    OTP VERIFICATION SECTION START
    ========================== -->
    <section class="login-area section-padding ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card common-wrapper">
                        <div class="card-body">
                            <h2 class="card-title text-center">Email confirmation
                            </h2>
                            <p class="card-text text-center mb-4">Enter the OTP sent to your email to reset your password.</p>
                            <?php if (isset($message)): ?>
                                <div class="alert alert-info text-center"><?php echo $message; ?></div>
                            <?php endif; ?>
                            <form method="post">
                                <div class="input-item">
                                    <label class="input-label">OTP Code</label>
                                    <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                                </div>

                                <!-- <div class="theme-btn-button w-100">
                                    <button type="submit" name="verify" class="btn text-white">Verify OTP</button>
                                </div> -->
                                <div class="theme-btn w-100">
                                    <a href="{{ route('reset_password') }}" class="">Reset your password</a>
                                </div>
                            </form>

                            <div class="text-center mt-3">
                                <p>Didn't receive OTP?

                                <form method="post" style="display:inline;">
                                    <button type="submit" name="resend" class="btn-link">Resend</button>
                                </form>

                                <span id="timer">Resend in <span id="countdown"></span> seconds</span>

                            </p>
                            </div>
                            <p class="text-center mt-3">
                                Back to <a href="login.php">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================
    OTP VERIFICATION SECTION END
    ========================== -->
</main>



@include('frontend.layout.footer')
