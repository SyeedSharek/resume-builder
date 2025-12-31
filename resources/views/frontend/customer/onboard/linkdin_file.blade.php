@include('frontend.layout.header')

<main>

    <div class="onboarding inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="common-card-wrap position-relative text-center scroll-animate" data-anim="fade-in-up">
                        <div
                            class="back-link d-flex align-items-center justify-content-start text-start mb-0 position-absolute">
                            <a href="{{ route('customer.onboarding2') }}" class="text-decoration-none mb-0"><i
                                    class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <h3 class="common-title">Let's get your information from your Linkdin Profile</h3>
                        <h4 class="">IMPORT YOUR RESUME FROM YOUR LINKDIN</h4>
                        <div class="billing-box">
                            <div class="form-group position-relative">
                                <i class="fas fa-file-import position-absolute"
                                    style="left: 10px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                                <input type="text" class="form-control ps-5"
                                    placeholder="Upload Document (DOC, PDF)">
                            </div>


                            <div class="footer-link mt-4">
                                <a href="{{ route('customer.dashboard') }}"
                                    class="text-muted text-decoration-none">Close and go to dashboard</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</main>

@include('frontend.layout.footer')
