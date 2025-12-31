@include('frontend.layout.header2')

<main>


    <!-- =========================
    Thanks page START
    ========================== -->
    <div class="thanks-area inner-page-mtb">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="common-card-wrap text-center scroll-animate" data-anim="fade-in-up">
                        <h3 class="common-title">Thank you for your order!</h3>
                        <p>Your subscription to the 'Pro Plan' is now active. You will be redirected to your dashboard shortly.</p>
                        <div class="theme-btn w-100">
                            <a href="{{ url('/') }}">Go to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    Thanks page END
    ========================== -->


</main>

@include('frontend.layout.footer')
