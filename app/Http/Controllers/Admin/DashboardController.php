<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Resume;
use App\Models\JobListing;
use App\Models\Course;
use App\Models\Order;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_resumes' => Resume::count(),
            'total_jobs' => JobListing::count(),
            'total_courses' => Course::count(),
            'total_orders' => Order::count(),
            'monthly_revenue' => Revenue::whereMonth('revenue_date', now()->month)->where('status', 'completed')->sum('amount'),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'active_jobs' => JobListing::where('status', 'active')->count(),
        ];

        // Get yearly revenue data from Revenue model
        $revenueData = Revenue::selectRaw('YEAR(revenue_date) as year, SUM(amount) as revenue')
                           ->where('status', 'completed')
                           ->groupBy('year')
                           ->orderBy('year')
                           ->pluck('revenue', 'year')
                           ->toArray();

        $recentUsers = User::with('profile')->latest()->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('backend.admin.dashboard.index', compact('stats', 'recentUsers', 'recentOrders', 'revenueData'));
    }

    public function getRevenueData()
    {
        $revenueData = Revenue::selectRaw('YEAR(revenue_date) as year, SUM(amount) as revenue')
                           ->where('status', 'completed')
                           ->groupBy('year')
                           ->orderBy('year')
                           ->get()
                           ->pluck('revenue', 'year')
                           ->toArray();

        return response()->json($revenueData);
    }

    public function notifications()
    {
        return view('backend.admin.notifications.index');
    }
}