@include('frontend.layout.header2')

<main>


    <!-- =========================
    Payment Details SECTION START
    ========================== -->
    <div class="payment-details inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="common-card-wrap">
                        <h3 class="common-title">Payment Details</h3>
                        <div class="billing-box">
                            <form action="">
                                <div class="form-group">
                                    <label for="card-number">Card Number</label>
                                    <input type="text" id="card-number" placeholder="1234 5678 9012 3456">
                                </div>
                                <div class="form-group">
                                    <label for="expiry-date">Expiry Date</label>
                                    <input type="text" id="expiry-date" placeholder="MM/YY">
                                </div>
                                <div class="form-group">
                                    <label for="cvv">CVV</label>
                                    <input type="text" id="cvv" placeholder="12333">
                                </div>
                                <div class="form-group">
                                    <label for="name-on-card">Name on Card</label>
                                    <input type="text" id="name-on-card" placeholder="Sirajul Islam">
                                </div>
                            </form>
                        </div>
                        <div class="theme-btn w-100">
                            <a href="{{ route('payment.review_pay') }}">Next</a>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" checked>
                                <label class="form-check-label" for="flexCheckDefault">
                                    Secured by Stripe
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Payment Details SECTION END
    ========================== -->


</main>

@include('frontend.layout.footer')
