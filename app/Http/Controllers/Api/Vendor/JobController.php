<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\JobResource;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = auth()->user()->company->jobs()->with(['applications']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['status', 'job_type', 'experience_level', 'location']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['title', 'description']);
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $jobs = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($jobs->through(fn($job) => new JobResource($job)));
    }

    public function show(Job $job)
    {
        $this->authorize('view', $job);
        return $this->resource(new JobResource($job->load(['applications.user', 'requirements', 'benefits'])));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/vendor/jobs",
     *     tags={"Vendor Services"},
     *     summary="Create new job posting",
     *     description="Create a new job posting with requirements, benefits, and skills",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title", "description", "requirements", "job_type", "experience_level", "location", "salary_currency", "expires_at"},
     *             @OA\Property(property="title", type="string", example="Senior Software Developer"),
     *             @OA\Property(property="description", type="string", example="We are looking for an experienced software developer..."),
     *             @OA\Property(property="requirements", type="string", example="5+ years experience in PHP, Laravel..."),
     *             @OA\Property(property="job_type", type="string", enum={"full-time", "part-time", "contract", "freelance", "internship"}, example="full-time"),
     *             @OA\Property(property="experience_level", type="string", enum={"entry", "mid", "senior", "executive"}, example="senior"),
     *             @OA\Property(property="location", type="string", example="New York, NY"),
     *             @OA\Property(property="remote", type="boolean", example=true),
     *             @OA\Property(property="salary_min", type="number", example=80000),
     *             @OA\Property(property="salary_max", type="number", example=120000),
     *             @OA\Property(property="salary_currency", type="string", example="USD"),
     *             @OA\Property(property="benefits", type="array", @OA\Items(type="string"), example={"Health Insurance", "401k", "Remote Work"}),
     *             @OA\Property(property="skills_required", type="array", @OA\Items(type="string"), example={"PHP", "Laravel", "MySQL", "JavaScript"}),
     *             @OA\Property(property="expires_at", type="string", format="date", example="2024-03-01"),
     *             @OA\Property(property="application_deadline", type="string", format="date", example="2024-02-28")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Job created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Job")
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'job_type' => 'required|in:full-time,part-time,contract,freelance,internship',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'location' => 'required|string|max:255',
            'remote' => 'boolean',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_currency' => 'required|string|size:3',
            'benefits' => 'array',
            'skills_required' => 'array',
            'expires_at' => 'required|date|after:today',
            'application_deadline' => 'nullable|date|before_or_equal:expires_at'
        ]);

        $validated['company_id'] = auth()->user()->company->id;
        $validated['posted_by'] = auth()->id();
        $validated['status'] = 'draft';

        $job = Job::create($validated);

        if (isset($validated['benefits'])) {
            $job->benefits()->createMany(
                collect($validated['benefits'])->map(fn($benefit) => ['name' => $benefit])
            );
        }

        if (isset($validated['skills_required'])) {
            $job->skills()->createMany(
                collect($validated['skills_required'])->map(fn($skill) => ['name' => $skill])
            );
        }

        return $this->resource(new JobResource($job), 'Job created successfully', 201);
    }

    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'requirements' => 'string',
            'job_type' => 'in:full-time,part-time,contract,freelance,internship',
            'experience_level' => 'in:entry,mid,senior,executive',
            'location' => 'string|max:255',
            'remote' => 'boolean',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_currency' => 'string|size:3',
            'benefits' => 'array',
            'skills_required' => 'array',
            'expires_at' => 'date|after:today',
            'application_deadline' => 'nullable|date|before_or_equal:expires_at'
        ]);

        $job->update($validated);

        if (isset($validated['benefits'])) {
            $job->benefits()->delete();
            $job->benefits()->createMany(
                collect($validated['benefits'])->map(fn($benefit) => ['name' => $benefit])
            );
        }

        if (isset($validated['skills_required'])) {
            $job->skills()->delete();
            $job->skills()->createMany(
                collect($validated['skills_required'])->map(fn($skill) => ['name' => $skill])
            );
        }

        return $this->resource(new JobResource($job), 'Job updated successfully');
    }

    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);
        
        if ($job->applications()->exists()) {
            return $this->error('Cannot delete job with existing applications', null, 422);
        }

        $job->delete();
        return $this->success(null, 'Job deleted successfully');
    }

    public function publish(Job $job)
    {
        $this->authorize('update', $job);
        
        if (!$this->canPublishJob($job)) {
            return $this->error('Job is not ready for publishing. Please ensure all required fields are filled.', null, 422);
        }

        $job->update(['status' => 'published', 'published_at' => now()]);
        
        return $this->resource(new JobResource($job), 'Job published successfully');
    }

    public function unpublish(Job $job)
    {
        $this->authorize('update', $job);
        
        $job->update(['status' => 'draft']);
        
        return $this->resource(new JobResource($job), 'Job unpublished successfully');
    }

    public function duplicate(Job $job)
    {
        $this->authorize('view', $job);
        
        $newJob = $job->replicate();
        $newJob->title = $job->title . ' (Copy)';
        $newJob->status = 'draft';
        $newJob->published_at = null;
        $newJob->expires_at = now()->addDays(30);
        $newJob->save();

        // Duplicate benefits and skills
        foreach ($job->benefits as $benefit) {
            $newJob->benefits()->create($benefit->toArray());
        }

        foreach ($job->skills as $skill) {
            $newJob->skills()->create($skill->toArray());
        }

        return $this->resource(new JobResource($newJob), 'Job duplicated successfully', 201);
    }

    public function analytics(Job $job)
    {
        $this->authorize('view', $job);
        
        $data = [
            'views_count' => $job->views_count,
            'applications_count' => $job->applications()->count(),
            'applications_by_status' => $job->applications()
                                          ->select('status', DB::raw('count(*) as count'))
                                          ->groupBy('status')
                                          ->get(),
            'daily_views' => $this->getDailyViews($job),
            'daily_applications' => $this->getDailyApplications($job),
            'top_sources' => $this->getTopSources($job),
            'conversion_rate' => $this->getConversionRate($job)
        ];

        return $this->success($data, 'Job analytics retrieved successfully');
    }

    public function preview(Job $job)
    {
        $this->authorize('view', $job);
        
        $previewData = [
            'job' => new JobResource($job->load(['company', 'benefits', 'skills'])),
            'similar_jobs' => $this->getSimilarJobs($job),
            'company_other_jobs' => $this->getCompanyOtherJobs($job)
        ];

        return $this->success($previewData, 'Job preview data retrieved successfully');
    }

    private function canPublishJob(Job $job): bool
    {
        return !empty($job->title) && 
               !empty($job->description) && 
               !empty($job->requirements) &&
               $job->expires_at > now();
    }

    private function getDailyViews(Job $job)
    {
        // This would require a job_views table to track daily views
        // For now, return mock data
        return collect(range(0, 6))->map(function($i) {
            return [
                'date' => now()->subDays($i)->toDateString(),
                'views' => rand(10, 100)
            ];
        })->reverse()->values();
    }

    private function getDailyApplications(Job $job)
    {
        return $job->applications()
                  ->where('created_at', '>=', now()->subDays(7))
                  ->select(
                      DB::raw('DATE(created_at) as date'),
                      DB::raw('COUNT(*) as applications')
                  )
                  ->groupBy('date')
                  ->orderBy('date')
                  ->get();
    }

    private function getTopSources(Job $job)
    {
        // This would require tracking application sources
        // For now, return mock data
        return [
            ['source' => 'Direct', 'count' => 45],
            ['source' => 'LinkedIn', 'count' => 32],
            ['source' => 'Indeed', 'count' => 28],
            ['source' => 'Google', 'count' => 15]
        ];
    }

    private function getConversionRate(Job $job)
    {
        $views = $job->views_count;
        $applications = $job->applications()->count();
        
        return $views > 0 ? round(($applications / $views) * 100, 2) : 0;
    }

    private function getSimilarJobs(Job $job)
    {
        return Job::where('id', '!=', $job->id)
                 ->where('company_id', $job->company_id)
                 ->where('status', 'published')
                 ->limit(3)
                 ->get();
    }

    private function getCompanyOtherJobs(Job $job)
    {
        return Job::where('id', '!=', $job->id)
                 ->where('company_id', $job->company_id)
                 ->where('status', 'published')
                 ->where('expires_at', '>', now())
                 ->limit(5)
                 ->get();
    }
}