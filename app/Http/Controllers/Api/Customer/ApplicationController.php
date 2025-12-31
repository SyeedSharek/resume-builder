<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = auth()->user()->applications()->with(['job.company', 'resume']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['status', 'job_type']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $applications = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($applications->through(fn($app) => new ApplicationResource($app)));
    }

    public function show(Application $application)
    {
        $this->authorize('view', $application);
        return $this->resource(new ApplicationResource($application->load(['job.company', 'resume', 'interviews'])));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'resume_id' => 'required|exists:resumes,id',
            'cover_letter' => 'required|string|max:2000',
            'expected_salary' => 'nullable|numeric|min:0',
            'available_from' => 'nullable|date|after_or_equal:today'
        ]);

        // Check if job is still available
        $job = Job::findOrFail($validated['job_id']);
        if ($job->status !== 'published' || $job->expires_at <= now()) {
            return $this->error('Job is no longer available for applications', null, 422);
        }

        // Check if user already applied
        $existingApplication = Application::where('user_id', auth()->id())
                                         ->where('job_id', $validated['job_id'])
                                         ->first();
        
        if ($existingApplication) {
            return $this->error('You have already applied for this job', null, 422);
        }

        // Verify resume belongs to user
        $resume = auth()->user()->resumes()->findOrFail($validated['resume_id']);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';
        
        $application = Application::create($validated);

        // Send notification to employer
        $job->company->users()->each(function($user) use ($application) {
            $user->notify(new \App\Notifications\NewJobApplication($application));
        });

        return $this->resource(new ApplicationResource($application->load(['job', 'resume'])), 'Application submitted successfully', 201);
    }

    public function withdraw(Application $application)
    {
        $this->authorize('update', $application);
        
        if (in_array($application->status, ['hired', 'rejected'])) {
            return $this->error('Cannot withdraw application with current status', null, 422);
        }

        $application->update([
            'status' => 'withdrawn',
            'withdrawn_at' => now()
        ]);

        return $this->resource(new ApplicationResource($application), 'Application withdrawn successfully');
    }

    public function status(Application $application)
    {
        $this->authorize('view', $application);
        
        $statusHistory = [
            'applied' => $application->created_at,
            'viewed' => $application->viewed_at,
            'shortlisted' => $application->shortlisted_at,
            'interviewed' => $application->interviews()->exists() ? $application->interviews()->first()->scheduled_at : null,
            'hired' => $application->hired_at,
            'rejected' => $application->rejected_at,
            'withdrawn' => $application->withdrawn_at
        ];

        $data = [
            'current_status' => $application->status,
            'status_history' => array_filter($statusHistory),
            'next_steps' => $this->getNextSteps($application),
            'timeline' => $this->getApplicationTimeline($application)
        ];

        return $this->success($data, 'Application status retrieved successfully');
    }

    private function getNextSteps(Application $application): array
    {
        return match($application->status) {
            'pending' => ['Wait for employer review', 'Keep your profile updated'],
            'shortlisted' => ['Prepare for potential interview', 'Review job requirements'],
            'interviewed' => ['Wait for final decision', 'Send thank you note'],
            'hired' => ['Prepare for onboarding', 'Review offer details'],
            'rejected' => ['Apply for similar positions', 'Update your resume'],
            'withdrawn' => ['Consider reapplying later', 'Look for other opportunities'],
            default => []
        };
    }

    private function getApplicationTimeline(Application $application): array
    {
        $timeline = [];
        
        $timeline[] = [
            'event' => 'Application Submitted',
            'date' => $application->created_at->toISOString(),
            'status' => 'completed'
        ];

        if ($application->viewed_at) {
            $timeline[] = [
                'event' => 'Application Viewed',
                'date' => $application->viewed_at->toISOString(),
                'status' => 'completed'
            ];
        }

        if ($application->shortlisted_at) {
            $timeline[] = [
                'event' => 'Application Shortlisted',
                'date' => $application->shortlisted_at->toISOString(),
                'status' => 'completed'
            ];
        }

        foreach ($application->interviews as $interview) {
            $timeline[] = [
                'event' => 'Interview Scheduled',
                'date' => $interview->scheduled_at->toISOString(),
                'status' => $interview->status
            ];
        }

        if ($application->hired_at) {
            $timeline[] = [
                'event' => 'Hired',
                'date' => $application->hired_at->toISOString(),
                'status' => 'completed'
            ];
        }

        if ($application->rejected_at) {
            $timeline[] = [
                'event' => 'Application Rejected',
                'date' => $application->rejected_at->toISOString(),
                'status' => 'completed'
            ];
        }

        return $timeline;
    }
}