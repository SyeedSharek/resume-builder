@include('frontend.layout.header')


<main>
    <!-- =========================
    RESET PASSWORD SECTION START
    ========================== -->
    <section class="login-area section-padding ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card common-wrapper">
                        <div class="card-body">
                            <h2 class="card-title text-center">Reset Password
                            </h2>
                            <p class="card-text text-center mb-4">Enter your new password to complete the reset.</p>
                            <?php if (isset($message)): ?>
                                <div class="alert alert-info text-center"><?php echo $message; ?></div>
                            <?php endif; ?>
                            <form method="post">
                                <div class="input-item">
                                    <label class="input-label">New Password</label>
                                    <input type="password" name="new_password" placeholder="Enter new password" required>
                                </div>
                                <div class="input-item">
                                    <label class="input-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                                </div>

                                <!-- <div class="theme-btn w-100">
                                    <button type="submit" class="btn">Reset Password</button>
                                </div> -->
                                <div class="theme-btn w-100">
                                    <a href="{{ route('customer.dashboard') }}" class="">Save</a>
                                </div>
                            </form>
                            <p class="text-center mt-3">
                                Back to <a href="{{ route('login') }}">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================
    RESET PASSWORD SECTION END
    ========================== -->
</main>

@include('frontend.layout.footer')
