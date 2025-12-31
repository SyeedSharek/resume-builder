<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['user', 'subscriptionPlan']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('subscriptionPlan', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Plan filter
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $subscriptions = $query->latest()->paginate(20);

        // Statistics
        $stats = [
            'total' => Subscription::count(),
            'active' => Subscription::where('status', 'active')->count(),
            'expired' => Subscription::where('status', 'expired')->count(),
            'cancelled' => Subscription::where('status', 'cancelled')->count(),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
        ];

        $plans = Plan::active()->get();

        return view('backend.admin.subscriptions.index', compact('subscriptions', 'stats', 'plans'));
    }

    public function create()
    {
        $users = User::whereHas('roles', fn($q) => $q->where('name', 'customer'))
            ->whereDoesntHave('userSubscriptions', fn($q) => $q->where('status', 'active'))
            ->get();
        $plans = Plan::active()->get();
        
        return view('backend.admin.subscriptions.create', compact('users', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'status' => 'required|in:active,inactive,expired,cancelled',
            'auto_renew' => 'boolean',
            'payment_gateway' => 'nullable|string',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        $startDate = Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addDays($plan->duration_days);

        $subscription = Subscription::create([
            'user_id' => $request->user_id,
            'plan_id' => $request->plan_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $request->status,
            'auto_renew' => $request->boolean('auto_renew'),
            'payment_gateway' => $request->payment_gateway,
        ]);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription created successfully.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'subscriptionPlan']);
        
        // Get payment history
        $payments = Payment::where('user_id', $subscription->user_id)
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get();

        // Calculate subscription metrics
        $metrics = [
            'days_remaining' => $subscription->end_date ? now()->diffInDays($subscription->end_date, false) : 0,
            'usage_percentage' => $this->calculateUsagePercentage($subscription),
            'total_paid' => $payments->sum('amount'),
            'last_payment' => $payments->first(),
        ];

        return view('backend.admin.subscriptions.show', compact('subscription', 'payments', 'metrics'));
    }

    public function edit(Subscription $subscription)
    {
        $users = User::whereHas('roles', fn($q) => $q->where('name', 'customer'))->get();
        $plans = Plan::active()->get();
        
        return view('backend.admin.subscriptions.edit', compact('subscription', 'users', 'plans'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,inactive,expired,cancelled',
            'auto_renew' => 'boolean',
            'payment_gateway' => 'nullable|string',
        ]);

        $subscription->update([
            'user_id' => $request->user_id,
            'plan_id' => $request->plan_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'auto_renew' => $request->boolean('auto_renew'),
            'payment_gateway' => $request->payment_gateway,
        ]);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        
        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->update([
            'status' => 'cancelled',
            'auto_renew' => false,
        ]);

        return redirect()->back()
            ->with('success', 'Subscription cancelled successfully.');
    }

    public function renew(Subscription $subscription)
    {
        $plan = $subscription->subscriptionPlan;
        $newEndDate = $subscription->end_date->copy()->addDays($plan->duration_days);

        $subscription->update([
            'end_date' => $newEndDate,
            'status' => 'active',
        ]);

        return redirect()->back()
            ->with('success', 'Subscription renewed successfully.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:cancel,activate,delete',
            'subscriptions' => 'required|array',
            'subscriptions.*' => 'exists:subscriptions,id',
        ]);

        $subscriptions = Subscription::whereIn('id', $request->subscriptions);

        switch ($request->action) {
            case 'cancel':
                $subscriptions->update(['status' => 'cancelled', 'auto_renew' => false]);
                $message = 'Selected subscriptions cancelled successfully.';
                break;
            case 'activate':
                $subscriptions->update(['status' => 'active']);
                $message = 'Selected subscriptions activated successfully.';
                break;
            case 'delete':
                $subscriptions->delete();
                $message = 'Selected subscriptions deleted successfully.';
                break;
        }

        return redirect()->back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $subscriptions = Subscription::with(['user', 'subscriptionPlan'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();

        $filename = 'subscriptions_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($subscriptions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Plan', 'Price', 'Start Date', 'End Date', 'Status', 'Auto Renew']);

            foreach ($subscriptions as $subscription) {
                fputcsv($file, [
                    $subscription->id,
                    $subscription->user->name,
                    $subscription->user->email,
                    $subscription->subscriptionPlan->name,
                    $subscription->subscriptionPlan->price,
                    $subscription->start_date->format('Y-m-d'),
                    $subscription->end_date->format('Y-m-d'),
                    $subscription->status,
                    $subscription->auto_renew ? 'Yes' : 'No',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function calculateUsagePercentage(Subscription $subscription)
    {
        if (!$subscription->start_date || !$subscription->end_date) {
            return 0;
        }

        $totalDays = $subscription->start_date->diffInDays($subscription->end_date);
        $usedDays = $subscription->start_date->diffInDays(now());
        
        return $totalDays > 0 ? min(100, ($usedDays / $totalDays) * 100) : 0;
    }
}
