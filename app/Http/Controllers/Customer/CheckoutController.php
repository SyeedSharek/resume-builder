<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Plan;
use App\Models\UserSubscription;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $planId = session('selected_plan');

        if (! $planId) {
            return redirect()->route('pricing.index')->with('error', 'Please select a plan first.');
        }

        $plan = Plan::findOrFail($planId);

                             // Calculate tax (you can customize this logic)
        $taxRate     = 0.10; // 10% tax
        $taxAmount   = $plan->price * $taxRate;
        $totalAmount = $plan->price + $taxAmount;

        return view('frontend.checkout.index', compact('plan', 'taxAmount', 'totalAmount'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'billing_name'    => 'required|string|max:255',
            'billing_email'   => 'required|email|max:255',
            'billing_phone'   => 'required|string|max:20',
            'billing_address' => 'required|string|max:500',
            'billing_city'    => 'required|string|max:100',
            'billing_state'   => 'required|string|max:100',
            'billing_zip'     => 'required|string|max:20',
            'billing_country' => 'required|string|max:100',
            'payment_method'  => 'required|in:cod,bkash,nagad,sslcommerz,stripe,payoneer,paypal',
        ]);

        $planId = session('selected_plan');
        if (! $planId) {
            return redirect()->route('pricing.index')->with('error', 'Please select a plan first.');
        }

        $plan = Plan::findOrFail($planId);

        // Calculate amounts
        $taxRate     = 0.10;
        $taxAmount   = $plan->price * $taxRate;
        $totalAmount = $plan->price + $taxAmount;

        // Create order
        $order = Order::create([
            'order_number'    => Order::generateOrderNumber(),
            'user_id'         => auth()->id(),
            'plan_id'         => $plan->id,
            'total'           => $totalAmount,
            'tax_amount'      => $taxAmount,
            'status'          => $request->payment_method === 'cod' ? 'pending' : 'processing',
            'payment_method'  => $request->payment_method,
            'billing_address' => json_encode($request->only([
                'billing_name', 'billing_email', 'billing_phone', 'billing_address',
                'billing_city', 'billing_state', 'billing_zip', 'billing_country',
            ])),
        ]);

        // For COD, create subscription immediately
        if ($request->payment_method === 'cod') {
            $this->createSubscription($order);
            $order->update(['status' => 'completed', 'paid_at' => now()]);
        }

        // Clear selected plan from session
        session()->forget('selected_plan');

        return redirect()->route('customer.checkout.success', ['order' => $order->id]);
    }

    public function success(Request $request)
    {
        $order = Order::where('user_id', auth()->id())
            ->findOrFail($request->order);

        return view('frontend.checkout.success', compact('order'));
    }

    public function cancel()
    {
        return view('frontend.checkout.cancel');
    }

    // private function createSubscription(Order $order)
    // {

    //     $startsAt = now();
    //     $endsAt   = $startsAt->copy()->addDays($order->plan->duration_days);

    //     UserSubscription::create([
    //         'user_id'         => $order->user_id,
    //         'plan_id'         => $order->plan_id,
    //         'start_date'      => $startsAt,
    //         'end_date'        => $endsAt,
    //         'status'          => 'active',
    //         'payment_gateway' => $order->payment_method,
    //     ]);
    // }

    private function createSubscription(Order $order)
{
    // যদি order এর সাথে plan না থাকে
    if (! $order->plan) {
        // Option 1: Log the issue
        \Log::warning("Order #{$order->id} does not have a valid plan.");

        // Option 2: User-friendly response
        session()->flash('error', 'This order does not have a valid subscription plan. Please contact support.');
        return false; // অথবা redirect করা যাবে controller থেকে
    }

    $startsAt = now();
    $endsAt   = $startsAt->copy()->addDays($order->plan->duration_days);

    UserSubscription::create([
        'user_id'         => $order->user_id,
        'plan_id'         => $order->plan_id,
        'start_date'      => $startsAt,
        'end_date'        => $endsAt,
        'status'          => 'active',
        'payment_gateway' => $order->payment_method,
    ]);

    return true;
}




}
