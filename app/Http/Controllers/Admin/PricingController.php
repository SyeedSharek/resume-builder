<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('subscriptions')->latest()->paginate(20);
        return view('backend.admin.pricing.index', compact('plans'));
    }
}