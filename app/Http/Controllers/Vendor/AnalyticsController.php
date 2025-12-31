<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\User;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;
        
        $stats = [
            'total_jobs' => JobListing::where('company_id', $companyId)->count(),
            'total_applications' => JobApplication::whereHas('jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->count(),
            'total_interviews' => Interview::whereHas('jobApplication.jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->count(),
            'hired_candidates' => JobApplication::whereHas('jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->where('status', 'hired')->count()
        ];

        $monthlyData = $this->getMonthlyData($companyId);
        $jobPerformance = $this->getJobPerformance($companyId);
        $applicationTrends = $this->getApplicationTrends($companyId);

        return view('backend.vendor.analytics.index', compact('stats', 'monthlyData', 'jobPerformance', 'applicationTrends'));
    }

    private function getMonthlyData($companyId)
    {
        $months = [];
        $applications = [];
        $interviews = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $applications[] = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->whereMonth('created_at', $date->month)
              ->whereYear('created_at', $date->year)
              ->count();
              
            $interviews[] = Interview::whereHas('jobApplication.jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->whereMonth('created_at', $date->month)
              ->whereYear('created_at', $date->year)
              ->count();
        }
        
        return compact('months', 'applications', 'interviews');
    }

    private function getJobPerformance($companyId)
    {
        return JobListing::where('company_id', $companyId)
            ->withCount('jobApplications')
            ->orderBy('job_applications_count', 'desc')
            ->limit(10)
            ->get();
    }

    private function getApplicationTrends($companyId)
    {
        $statuses = ['pending', 'reviewed', 'shortlisted', 'interviewed', 'hired', 'rejected'];
        $data = [];
        
        foreach ($statuses as $status) {
            $data[$status] = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->where('status', $status)->count();
        }
        
        return $data;
    }
}