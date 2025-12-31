<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgetController extends Controller
{
    public function resetPassword(){
        return view('frontend.page.forget_password.reset-password');
    }

    public function otp(){
        return view('frontend.page.forget_password.otp');
    }

     public function forgetEmail(){
        return view('frontend.page.forget_password.forget-email');
    }














}
