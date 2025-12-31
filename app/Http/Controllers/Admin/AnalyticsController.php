<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Download;
use App\Models\JobListing;
use App\Models\Order;
use App\Models\Resume;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\Enrollment;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $analytics = [
            'overview' => $this->getOverviewStats(),
            'user_growth' => $this->getUserGrowthData(),
            'revenue_data' => $this->getRevenueData(),
            'popular_courses' => $this->getPopularCourses(),
            'job_stats' => $this->getJobStats(),
            'user_distribution' => $this->getUserDistribution(),
            'recent_activities' => $this->getRecentActivities(),
            'top_performers' => $this->getTopPerformers(),
        ];

        return view('backend.admin.analytics.index', compact('analytics'));
    }

    private function getOverviewStats()
    {
        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();
        
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', $currentMonth->month)->count();
        $newUsersLastMonth = User::whereMonth('created_at', $lastMonth->month)->count();
        $userGrowth = $newUsersLastMonth > 0 ? (($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100 : 0;
        
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereMonth('created_at', $currentMonth->month)->sum('amount');
        $lastMonthRevenue = Payment::where('status', 'completed')
            ->whereMonth('created_at', $lastMonth->month)->sum('amount');
        $revenueGrowth = $lastMonthRevenue > 0 ? (($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;
        
        return [
            'total_users' => $totalUsers,
            'new_users_month' => $newUsersThisMonth,
            'user_growth' => round($userGrowth, 1),
            'total_revenue' => $totalRevenue,
            'monthly_revenue' => $monthlyRevenue,
            'revenue_growth' => round($revenueGrowth, 1),
            'total_resumes' => Resume::count(),
            'total_jobs' => JobListing::count(),
            'total_courses' => Course::count(),
            'active_enrollments' => Enrollment::where('status', 'active')->count(),
        ];
    }

    private function getUserGrowthData()
    {
        $months = [];
        $counts = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            $counts[] = User::whereYear('created_at', $date->year)
                           ->whereMonth('created_at', $date->month)
                           ->count();
        }

        return ['months' => $months, 'counts' => $counts];
    }

    private function getRevenueData()
    {
        $months = [];
        $revenue = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            $revenue[] = Payment::where('status', 'completed')
                             ->whereYear('created_at', $date->year)
                             ->whereMonth('created_at', $date->month)
                             ->sum('amount');
        }

        return ['months' => $months, 'revenue' => $revenue];
    }

    private function getPopularCourses()
    {
        return Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();
    }

    private function getJobStats()
    {
        return [
            'total_applications' => JobApplication::count(),
            'pending_applications' => JobApplication::where('status', 'pending')->count(),
            'accepted_applications' => JobApplication::where('status', 'accepted')->count(),
            'rejected_applications' => JobApplication::where('status', 'rejected')->count(),
        ];
    }

    private function getUserDistribution()
    {
        return User::select('role_id', DB::raw('count(*) as count'))
            ->with('role')
            ->groupBy('role_id')
            ->get()
            ->map(function ($item) {
                return [
                    'role' => $item->role->name ?? 'Unknown',
                    'count' => $item->count
                ];
            });
    }

    private function getRecentActivities()
    {
        return collect([
            User::latest()->take(3)->get()->map(fn($user) => [
                'type' => 'user_registered',
                'message' => "New user {$user->name} registered",
                'time' => $user->created_at,
                'icon' => 'bi-person-plus',
                'color' => 'success'
            ]),
            Resume::latest()->take(3)->get()->map(fn($resume) => [
                'type' => 'resume_created',
                'message' => "Resume '{$resume->title}' created",
                'time' => $resume->created_at,
                'icon' => 'bi-file-earmark-text',
                'color' => 'primary'
            ]),
            JobApplication::latest()->take(3)->get()->map(fn($app) => [
                'type' => 'job_applied',
                'message' => "New job application submitted",
                'time' => $app->created_at,
                'icon' => 'bi-briefcase',
                'color' => 'info'
            ])
        ])->flatten(1)->sortByDesc('time')->take(10);
    }

    private function getTopPerformers()
    {
        return [
            'top_instructors' => User::whereHas('role', fn($q) => $q->where('name', 'instructor'))
                ->withCount('courses')
                ->orderBy('courses_count', 'desc')
                ->take(5)
                ->get(),
            'top_companies' => User::whereHas('role', fn($q) => $q->where('name', 'vendor'))
                ->whereHas('company')
                ->with('company')
                ->get()
                ->map(function($user) {
                    $jobCount = $user->company ? $user->company->jobListings()->where('status', 'active')->count() : 0;
                    $user->job_listings_count = $jobCount;
                    return $user;
                })
                ->sortByDesc('job_listings_count')
                ->take(5)
        ];
    }
}