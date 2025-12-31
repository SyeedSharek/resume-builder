<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\UserSubscription;
use App\Models\Order;
use App\Models\UserPlanUsage;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get current active subscription
        $currentSubscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('plan')
            ->first();

        // Get usage data if user has active subscription
        $usage = null;
        if ($currentSubscription) {
            $usage = UserPlanUsage::getCurrentUsage($user->id, $currentSubscription->plan_id);
        }

        // Get recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('plan')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.subscriptions.index', compact('currentSubscription', 'usage', 'recentOrders'));
    }

    public function current()
    {
        $user = auth()->user();
        
        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('plan')
            ->first();

        if (!$subscription) {
            return redirect()->route('pricing.index')->with('message', 'You don\'t have an active subscription.');
        }

        $usage = UserPlanUsage::getCurrentUsage($user->id, $subscription->plan_id);

        return view('frontend.subscriptions.current', compact('subscription', 'usage'));
    }

    public function history()
    {
        $user = auth()->user();
        
        $subscriptions = UserSubscription::where('user_id', $user->id)
            ->with('plan')
            ->latest()
            ->paginate(10);

        return view('frontend.subscriptions.history', compact('subscriptions'));
    }

    public function invoices()
    {
        $user = auth()->user();
        
        $orders = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('plan')
            ->latest()
            ->paginate(10);

        return view('frontend.subscriptions.invoices', compact('orders'));
    }

    public function downloadInvoice(Order $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('frontend.subscriptions.invoice-pdf', compact('invoice'));
        
        return $pdf->download('invoice-' . $invoice->order_number . '.pdf');
    }

    public function cancel(Request $request)
    {
        $user = auth()->user();
        
        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$subscription) {
            return back()->with('error', 'No active subscription found.');
        }

        $subscription->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Your subscription has been cancelled successfully.');
    }
}