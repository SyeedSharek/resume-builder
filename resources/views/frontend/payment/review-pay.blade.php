@include('frontend.layout.header2')

<main>
    <!-- =========================
    Review Payment SECTION START
    ========================== -->
    <div class="review-payment inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="common-card-wrap scroll-animate" data-anim="fade-in-up">

                        <h2 style="text-align:center; font-size:28px; font-weight:700; color:#000;">Review & Pay</h2>

                        <!-- Order Summary -->
                        <div class="section-box">
                            <div class="section-title">Order Summary</div>
                            <div class="billing-box">
                                <div class="form-group">
                                    <label for="standard-plan">Standard</label>
                                    <div class="input-with-price">
                                        <input type="text" id="standard-plan" value="Monthly" readonly>
                                        <span class="price">$24</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="quality">Quality</label>
                                    <div class="input-with-price">
                                        <input type="text" id="quality" value="2" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="subtotal">Subtotal</label>
                                    <div class="input-with-price">
                                        <input type="text" id="subtotal" value="Monthly" readonly>
                                        <span class="price">$24</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Information -->
                        <div class="section-box">
                            <div class="section-title">Billing information</div>
                            <div class="billing-box">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <div class="input-with-icon">
                                        <input type="text" id="address" value="123 Elm Street, Anytown, CA 91234" readonly>
                                        <a href="#" class="edit-icon"><i class="fa-solid fa-pen"></i></a>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <div class="input-with-icon">
                                        <input type="email" id="email" value="john.smith@email.com" readonly>
                                        <a href="#" class="edit-icon"><i class="fa-solid fa-pen"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="section-box">
                            <div class="section-title">Payment method</div>
                            <div class="billing-box">
                            <div class="form-group">
                                    <label for="card">Card</label>
                                    <div class="input-with-card d-flex justify-content-between align-items-center">
                                        <img src="img/card/visa.png" alt="Visa">
                                        <span class="price">349***87</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Button -->
                        <div class="theme-btn w-100">
                            <a href="{{ route('payment.thanks') }}">Confirm and Pay</a>
                        </div>
                        <a href="{{ route('payment.payment_details') }}">Back to Payment details</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Review Payment SECTION END
    ========================== -->


</main>

@include('frontend.layout.footer')
