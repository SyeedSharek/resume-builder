@include('frontend.layout.header2')

<main>


    <!-- =========================
    Billing Information SECTION START
    ========================== -->
    <div class="billing-information inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="common-card-wrap scroll-animate" data-anim="fade-in-up">
                        <h3 class="common-title">Billing Information</h3>
                        <div class="billing-box">
                            <form action="">
                                <div class="form-group">
                                    <label for="full-name">Full Name</label>
                                    <input type="text" id="full-name" placeholder="Enter your full name">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" placeholder="Enter your email">
                                </div>
                                <div class="form-group">
                                    <label for="company-name">Company Name</label>
                                    <input type="text" id="company-name" placeholder="Enter your company name">
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="tel" id="phone" placeholder="Enter your phone number">
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" id="address" placeholder="Enter your address">
                                </div>
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" placeholder="Enter your city">
                                </div>
                                <div class="form-group">
                                    <label for="zip-code">zip code</label>
                                    <input type="text" id="zip-code" placeholder="Enter your zip code">
                                </div>
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <input type="text" id="country" placeholder="Enter your country">
                                </div>
                            </form>
                        </div>
                        <div class="theme-btn w-100">
                            <a href="{{ route('payment.payment_details') }}">Next</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Billing Information SECTION END
    ========================== -->


</main>

@include('frontend.layout.footer')
