<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $plans = Plan::where('status', 'active')
            ->orderBy('price')
            ->get();

        return view('frontend.pricing.index', compact('plans'));
    }

    public function selectPlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        
        // Store selected plan in session
        session(['selected_plan' => $plan->id]);

        // If user is not authenticated, redirect to login
        if (!auth()->check()) {
            return redirect()->route('login')->with('message', 'Please login to continue with your subscription.');
        }

        // If user is authenticated, redirect to checkout
        return redirect()->route('customer.checkout.index');
    }
}