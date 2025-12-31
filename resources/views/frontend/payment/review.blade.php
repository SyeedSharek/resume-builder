@include('frontend.layout.header2')

<main>


    <!-- =========================
    Review SECTION START
    ========================== -->
    <div class="review-area inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="common-card-wrap scroll-animate" data-anim="fade-in-up">
                        <h3 class="common-title">Review your plan</h3>

                        <div class="details-box mb-4">
                            <!-- Premium Plan Row -->
                            <div class="details-row">
                                <div class="item-info">
                                    <div class="item-name">Premium</div>
                                    <div class="item-price">$12/ month</div>
                                </div>
                                <div class="item-quantity">2</div>
                            </div>

                            <!-- Divider -->
                            <hr class="divider">

                            <!-- Subtotal Row -->
                            <div class="details-row">
                                <div class="subtotal-label">Subtotal</div>
                                <div class="subtotal-amount">$24 USD</div>
                            </div>
                        </div>

                        <div class="theme-btn w-100">
                            <a href="{{ route('payment.billing_information') }}">Continue to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Review SECTION END
    ========================== -->


</main>

@include('frontend.layout.footer')
