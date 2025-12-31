<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Order;
use App\Models\Course;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends BaseApiController
{
    public function index(Request $request)
    {
        $data = [
            'overview' => $this->getOverviewStats(),
            'revenue' => $this->getRevenueStats($request),
            'users' => $this->getUserStats($request),
            'growth' => $this->getGrowthStats($request)
        ];

        return $this->success($data, 'Analytics data retrieved successfully');
    }

    public function revenue(Request $request)
    {
        $period = $request->get('period', '30d');
        
        $data = [
            'total_revenue' => Order::where('status', 'completed')->sum('amount'),
            'monthly_revenue' => $this->getMonthlyRevenue(),
            'revenue_by_source' => $this->getRevenueBySource(),
            'top_earning_courses' => $this->getTopEarningCourses(),
            'subscription_revenue' => $this->getSubscriptionRevenue()
        ];

        return $this->success($data, 'Revenue analytics retrieved successfully');
    }

    public function users(Request $request)
    {
        $data = [
            'total_users' => User::count(),
            'users_by_role' => User::select('role', DB::raw('count(*) as count'))->groupBy('role')->get(),
            'active_users' => User::where('status', true)->count(),
            'new_registrations' => $this->getNewRegistrations(),
            'user_retention' => $this->getUserRetention()
        ];

        return $this->success($data, 'User analytics retrieved successfully');
    }

    private function getOverviewStats()
    {
        return [
            'total_users' => User::count(),
            'total_revenue' => Order::where('status', 'completed')->sum('amount'),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'total_courses' => Course::count(),
            'total_jobs' => Job::count()
        ];
    }

    private function getRevenueStats($request)
    {
        return [
            'today' => Order::whereDate('created_at', today())->sum('amount'),
            'this_month' => Order::whereMonth('created_at', now()->month)->sum('amount'),
            'last_month' => Order::whereMonth('created_at', now()->subMonth()->month)->sum('amount')
        ];
    }

    private function getUserStats($request)
    {
        return [
            'new_today' => User::whereDate('created_at', today())->count(),
            'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
            'active_users' => User::where('last_login_at', '>=', now()->subDays(30))->count()
        ];
    }

    private function getGrowthStats($request)
    {
        return [
            'user_growth' => $this->calculateGrowthRate(User::class),
            'revenue_growth' => $this->calculateRevenueGrowth(),
            'subscription_growth' => $this->calculateGrowthRate(Subscription::class)
        ];
    }

    private function getMonthlyRevenue()
    {
        return Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(amount) as revenue')
        )->whereYear('created_at', now()->year)
         ->groupBy('month')
         ->orderBy('month')
         ->get();
    }

    private function getRevenueBySource()
    {
        return Order::select('type', DB::raw('SUM(amount) as revenue'))
                   ->groupBy('type')
                   ->get();
    }

    private function getTopEarningCourses()
    {
        return Course::withSum('orders', 'amount')
                    ->orderBy('orders_sum_amount', 'desc')
                    ->limit(10)
                    ->get();
    }

    private function getSubscriptionRevenue()
    {
        return Subscription::where('status', 'active')
                          ->with('plan')
                          ->get()
                          ->sum(fn($sub) => $sub->plan->price);
    }

    private function getNewRegistrations()
    {
        return User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )->where('created_at', '>=', now()->subDays(30))
         ->groupBy('date')
         ->orderBy('date')
         ->get();
    }

    private function getUserRetention()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->count();
        
        return $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 2) : 0;
    }

    private function calculateGrowthRate($model)
    {
        $thisMonth = $model::whereMonth('created_at', now()->month)->count();
        $lastMonth = $model::whereMonth('created_at', now()->subMonth()->month)->count();
        
        return $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2) : 0;
    }

    private function calculateRevenueGrowth()
    {
        $thisMonth = Order::whereMonth('created_at', now()->month)->sum('amount');
        $lastMonth = Order::whereMonth('created_at', now()->subMonth()->month)->sum('amount');
        
        return $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2) : 0;
    }
}