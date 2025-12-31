<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\Company;

class DashboardController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()?->id;
        
        $totalJobs = JobListing::where('company_id', $companyId)->count();
        $totalApplications = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();
        $totalInterviews = Interview::whereHas('jobApplication.jobListing', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();
        $activeJobs = JobListing::where('company_id', $companyId)->where('status', 'active')->count();
        
        return view('backend.vendor.dashboard.index', compact(
            'totalJobs', 'totalApplications', 'totalInterviews', 'activeJobs'
        ));
    }
}