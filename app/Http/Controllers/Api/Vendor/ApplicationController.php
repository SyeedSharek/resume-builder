<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Application::whereHas('job', function($q) {
                                $q->where('company_id', auth()->user()->company->id);
                            })
                            ->with(['user.profile', 'job', 'resume']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['status', 'job_id', 'experience_level']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['cover_letter']);
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $applications = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($applications->through(fn($app) => new ApplicationResource($app)));
    }

    public function show(Application $application)
    {
        $this->authorize('view', $application);
        
        // Mark as viewed
        if (!$application->viewed_at) {
            $application->update(['viewed_at' => now()]);
        }
        
        return $this->resource(new ApplicationResource($application->load([
            'user.profile', 
            'job', 
            'resume.experiences', 
            'resume.education', 
            'resume.skills',
            'interviews'
        ])));
    }

    public function shortlist(Application $application)
    {
        $this->authorize('update', $application);
        
        if ($application->status === 'shortlisted') {
            return $this->error('Application is already shortlisted');
        }
        
        $application->update([
            'status' => 'shortlisted',
            'shortlisted_at' => now(),
            'reviewed_by' => auth()->id()
        ]);
        
        // Send notification to candidate
        $application->user->notify(new \App\Notifications\ApplicationShortlisted($application));
        
        return $this->resource(new ApplicationResource($application), 'Application shortlisted successfully');
    }

    public function reject(Request $request, Application $application)
    {
        $this->authorize('update', $application);
        
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:1000'
        ]);
        
        $application->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'reviewed_by' => auth()->id()
        ]);
        
        // Send notification to candidate
        $application->user->notify(new \App\Notifications\ApplicationRejected($application));
        
        return $this->resource(new ApplicationResource($application), 'Application rejected successfully');
    }

    public function hire(Request $request, Application $application)
    {
        $this->authorize('update', $application);
        
        $validated = $request->validate([
            'offer_details' => 'nullable|string',
            'salary_offered' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date|after:today'
        ]);
        
        $application->update([
            'status' => 'hired',
            'hired_at' => now(),
            'offer_details' => $validated['offer_details'] ?? null,
            'salary_offered' => $validated['salary_offered'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'reviewed_by' => auth()->id()
        ]);
        
        // Reject other applications for the same job
        Application::where('job_id', $application->job_id)
                  ->where('id', '!=', $application->id)
                  ->where('status', '!=', 'rejected')
                  ->update([
                      'status' => 'rejected',
                      'rejection_reason' => 'Position filled',
                      'rejected_at' => now()
                  ]);
        
        // Send notification to candidate
        $application->user->notify(new \App\Notifications\ApplicationHired($application));
        
        return $this->resource(new ApplicationResource($application), 'Candidate hired successfully');
    }

    public function byJob(Request $request, Job $job)
    {
        $this->authorize('view', $job);
        
        $query = $job->applications()->with(['user.profile', 'resume']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['status']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $applications = $query->paginate($paginationParams['per_page']);
        
        // Get application statistics
        $stats = [
            'total' => $job->applications()->count(),
            'new' => $job->applications()->where('status', 'pending')->count(),
            'shortlisted' => $job->applications()->where('status', 'shortlisted')->count(),
            'interviewed' => $job->applications()->where('status', 'interviewed')->count(),
            'hired' => $job->applications()->where('status', 'hired')->count(),
            'rejected' => $job->applications()->where('status', 'rejected')->count()
        ];
        
        return response()->json([
            'success' => true,
            'message' => 'Job applications retrieved successfully',
            'data' => $applications->through(fn($app) => new ApplicationResource($app)),
            'stats' => $stats,
            'errors' => null,
            'meta' => array_merge($this->getMeta(), [
                'pagination' => [
                    'current_page' => $applications->currentPage(),
                    'last_page' => $applications->lastPage(),
                    'per_page' => $applications->perPage(),
                    'total' => $applications->total(),
                    'from' => $applications->firstItem(),
                    'to' => $applications->lastItem(),
                    'has_more_pages' => $applications->hasMorePages(),
                ]
            ]),
        ]);
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:shortlist,reject,archive',
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'rejection_reason' => 'nullable|string|max:1000'
        ]);

        $applications = Application::whereIn('id', $validated['application_ids'])
                                  ->whereHas('job', function($q) {
                                      $q->where('company_id', auth()->user()->company->id);
                                  });

        switch ($validated['action']) {
            case 'shortlist':
                $applications->update([
                    'status' => 'shortlisted',
                    'shortlisted_at' => now(),
                    'reviewed_by' => auth()->id()
                ]);
                break;
                
            case 'reject':
                $applications->update([
                    'status' => 'rejected',
                    'rejected_at' => now(),
                    'rejection_reason' => $validated['rejection_reason'] ?? 'Bulk rejection',
                    'reviewed_by' => auth()->id()
                ]);
                break;
                
            case 'archive':
                $applications->update([
                    'archived_at' => now(),
                    'archived_by' => auth()->id()
                ]);
                break;
        }

        return $this->success(null, 'Bulk action completed successfully');
    }

    private function getMeta(): array
    {
        return [
            'timestamp' => now()->toISOString(),
            'request_id' => request()->header('X-Request-ID', uniqid()),
            'version' => 'v1',
        ];
    }
}