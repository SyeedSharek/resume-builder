<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoverLatterController extends Controller
{
    public function index()
    {

        return view('frontend.customer.dashboard.cover_latter.dashboard-ai-cover-letter');
    }
}
