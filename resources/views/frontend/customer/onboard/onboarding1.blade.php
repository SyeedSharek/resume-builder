@include('frontend.layout.header')

<main>

    <!-- =========================
    Onboarding 1 SECTION START
    ========================== -->
    <div class="onboarding inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="common-card-wrap text-center scroll-animate" data-anim="fade-in-up">
                        <h3 class="common-title">Hello, which document do you want to create today?</h3>
                        <div class="billing-box">
                            <div class="d-grid gap-3">
                                <a href="{{ route('customer.onboarding2') }}" class="option-btn">Resume</a>


                                <button class="option-btn d-flex justify-content-between align-items-center">
                                    <span>Cover Letter</span>
                                    <span class="pro-text">(Pro)</span>
                                </button>

                                <button class="option-btn">Resignation Letter</button>
                            </div>

                            <div class="footer-link mt-4">
                                <a href="{{ route('customer.dashboard') }}" class="text-muted text-decoration-none">Close and go to dashboard</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Onboarding 1 SECTION END
    ========================== -->

</main>

@include('frontend.layout.footer')
