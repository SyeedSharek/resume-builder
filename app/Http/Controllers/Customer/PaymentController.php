<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function history()
    {
        $user = auth()->user();
        
        $payments = Order::where('user_id', $user->id)
            ->with('plan')
            ->latest()
            ->paginate(10);

        return view('frontend.payments.history', compact('payments'));
    }

    public function webhook(Request $request)
    {
        // Handle payment gateway webhooks
        // This would be implemented based on the specific payment gateway
        
        return response()->json(['status' => 'success']);
    }
}