@include('frontend.layout.header')

<main>
     <!-- =========================
    Onboarding 2 SECTION START
    ========================== -->
    <div class="onboarding inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="common-card-wrap position-relative text-center scroll-animate" data-anim="fade-in-up">
                    <div class="back-link d-flex align-items-center justify-content-start text-start mb-0 position-absolute">
                        <a href="{{ route('customer.onboarding1') }}" class="text-decoration-none mb-0"><i class="fa-solid fa-arrow-left"></i> Back</a>
                    </div>
                        <h3 class="common-title">How would you like to create your resume?</h3>
                        <div class="billing-box">
                            <div class="d-grid gap-3">
                                <button class="option-btn">
                                <div class="option-title">
                                    From Scratch <span class="recommended">Recommended</span>
                                </div>
                                <div class="option-desc">
                                    This is the best way to get the most out of your resume – just follow the easy flow section by section
                                </div>
                                </button>

                                <a href="{{ route('customer.onboarding3') }}" class="option-btn">
                                <div class="option-title">
                                    From Resume Sample
                                </div>
                                <div class="option-desc">
                                    If it’s the first time you're writing a resume, a sample is a good way to see best practices for inspiration
                                </div>
                                </a>

                                <a href="{{ route('customer.import_file') }}" class="option-btn">
                                 <div class="option-title">
                                    Import your resume
                                </div>
                                <div class="option-desc">
                                    While we can't guarantee perfect results, we're constantly working to improve importing for a better user experience.
                                </div>
                                </a>

                                <a href="{{ route('customer.linkdin_file') }}" class="option-btn">
                                <div class="option-title">
                                    From LinkedIn!
                                </div>
                                <div class="option-desc">
                                    If you have a great LinkedIn profile, save time by importing your profile straight into a resume
                                </div>
                                </a>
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
    Onboarding 2 SECTION END
    ========================== -->


</main>

@include('frontend.layout.footer')
