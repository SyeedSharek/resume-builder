<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\Interview;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;
        
        $stats = [
            'total_reports' => 4,
            'generated_today' => 2,
            'scheduled' => 1,
            'exported' => 15
        ];

        return view('backend.vendor.reports.index', compact('stats'));
    }

    public function generate(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $type = $request->type;
        $dateRange = $request->date_range;
        
        switch ($type) {
            case 'applications':
                return $this->generateApplicationsReport($companyId, $dateRange);
            case 'interviews':
                return $this->generateInterviewsReport($companyId, $dateRange);
            case 'jobs':
                return $this->generateJobsReport($companyId, $dateRange);
            case 'hiring':
                return $this->generateHiringReport($companyId, $dateRange);
            default:
                return response()->json(['error' => 'Invalid report type'], 400);
        }
    }

    private function generateApplicationsReport($companyId, $dateRange)
    {
        $query = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            $query->whereBetween('created_at', $dates);
        }

        $applications = $query->with(['jobListing', 'user'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $applications,
            'summary' => [
                'total' => $applications->count(),
                'pending' => $applications->where('status', 'pending')->count(),
                'reviewed' => $applications->where('status', 'reviewed')->count(),
                'hired' => $applications->where('status', 'hired')->count()
            ]
        ]);
    }

    private function generateInterviewsReport($companyId, $dateRange)
    {
        $query = Interview::whereHas('jobApplication.jobListing', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            $query->whereBetween('scheduled_at', $dates);
        }

        $interviews = $query->with(['jobApplication.jobListing', 'jobApplication.user'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $interviews,
            'summary' => [
                'total' => $interviews->count(),
                'completed' => $interviews->where('status', 'completed')->count(),
                'scheduled' => $interviews->where('status', 'scheduled')->count(),
                'cancelled' => $interviews->where('status', 'cancelled')->count()
            ]
        ]);
    }

    private function generateJobsReport($companyId, $dateRange)
    {
        $query = JobListing::where('company_id', $companyId);

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            $query->whereBetween('created_at', $dates);
        }

        $jobs = $query->withCount('jobApplications')->get();
        
        return response()->json([
            'success' => true,
            'data' => $jobs,
            'summary' => [
                'total' => $jobs->count(),
                'active' => $jobs->where('status', 'active')->count(),
                'closed' => $jobs->where('status', 'closed')->count(),
                'total_applications' => $jobs->sum('job_applications_count')
            ]
        ]);
    }

    private function generateHiringReport($companyId, $dateRange)
    {
        $query = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->where('status', 'hired');

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            $query->whereBetween('updated_at', $dates);
        }

        $hiredCandidates = $query->with(['jobListing', 'user'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $hiredCandidates,
            'summary' => [
                'total_hired' => $hiredCandidates->count(),
                'avg_time_to_hire' => '15 days',
                'top_job' => $hiredCandidates->groupBy('job_id')->sortByDesc(function($group) {
                    return $group->count();
                })->first()->first()->jobListing->title ?? 'N/A'
            ]
        ]);
    }
}