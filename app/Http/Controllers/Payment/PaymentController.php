<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function billing()
    {

        return view('frontend.payment.billing-information');
    }


    public function payDetails()
    {

        return view('frontend.payment.payment-details');
    }

    public function reviewPay()
    {
        return view('frontend.payment.review-pay');
    }


    public function review()
    {
        return view('frontend.payment.review');
    }

    public function thanks()
    {
        return view('frontend.payment.thanks');
    }
}
