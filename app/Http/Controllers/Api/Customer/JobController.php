<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\JobResource;
use App\Models\JobListing;
use App\Models\SavedJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/customer/jobs",
     *     tags={"Customer Services"},
     *     summary="Browse available jobs",
     *     description="Get paginated list of published jobs with search and filtering options",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="page", in="query", description="Page number", @OA\Schema(type="integer", example=1)),
     *     @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", example=15)),
     *     @OA\Parameter(name="search", in="query", description="Search in title, description, requirements", @OA\Schema(type="string")),
     *     @OA\Parameter(name="location", in="query", description="Filter by location", @OA\Schema(type="string")),
     *     @OA\Parameter(name="job_type", in="query", description="Filter by job type", @OA\Schema(type="string", enum={"full-time", "part-time", "contract", "freelance", "internship"})),
     *     @OA\Parameter(name="experience_level", in="query", description="Filter by experience level", @OA\Schema(type="string", enum={"entry", "mid", "senior", "executive"})),
     *     @OA\Parameter(name="remote", in="query", description="Filter remote jobs", @OA\Schema(type="boolean")),
     *     @OA\Parameter(name="salary_min", in="query", description="Minimum salary", @OA\Schema(type="number")),
     *     @OA\Parameter(name="salary_max", in="query", description="Maximum salary", @OA\Schema(type="number")),
     *     @OA\Response(
     *         response=200,
     *         description="Jobs retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Job"))
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = JobListing::with(['company'])
                   ->where('status', 'active')
                   ->where('expires_at', '>', now());
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, [
            'location', 'job_type', 'experience_level', 'salary_min', 'salary_max', 'remote'
        ]);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['title', 'description', 'requirements']);
        $query = $this->applyJobFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $jobs = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($jobs->through(fn($job) => new JobResource($job)));
    }

    public function show(JobListing $job)
    {
        if ($job->status !== 'active' || $job->expires_at <= now()) {
            return $this->notFound('Job not available');
        }
 
        // Increment view count (job_listings table stores 'views')
        $job->increment('views');
        
        return $this->resource(new JobResource($job->load(['company'])));
    }

    public function similar(JobListing $job)
    {
        $similarJobs = JobListing::where('id', '!=', $job->id)
                         ->where('status', 'active')
                         ->where('expires_at', '>', now())
                         ->where(function($query) use ($job) {
                             $query->where('job_type', $job->job_type)
                                   ->orWhere('location', $job->location)
                                   ->orWhereRaw('MATCH(title, description) AGAINST(? IN NATURAL LANGUAGE MODE)', [$job->title]);
                         })
                         ->limit(5)
                         ->get();
 
        return $this->collection(JobResource::collection($similarJobs), 'Similar jobs retrieved successfully');
    }

    public function save(JobListing $job)
    {
        $saved = SavedJob::firstOrCreate([
            'user_id' => auth()->id(),
            'job_id' => $job->id
        ]);
 
        $message = $saved->wasRecentlyCreated ? 'Job saved successfully' : 'Job already saved';
        return $this->success(null, $message);
    }
 
    public function unsave(JobListing $job)
    {
        SavedJob::where('user_id', auth()->id())
               ->where('job_id', $job->id)
               ->delete();
 
        return $this->success(null, 'Job removed from saved list');
    }

    public function saved(Request $request)
    {
        $query = auth()->user()->savedJobs()
                             ->with(['job.company'])
                             ->whereHas('job', function($q) {
                                 $q->where('status', 'active')
                                   ->where('expires_at', '>', now());
                             });
        
        $paginationParams = $this->getPaginationParams($request);
        $savedJobs = $query->paginate($paginationParams['per_page']);
        
        $jobs = $savedJobs->through(fn($savedJob) => new JobResource($savedJob->job));
        
        return $this->paginated($jobs);
    }

    private function applyJobFilters($query, $filters)
    {
        if (isset($filters['location'])) {
            $query->where('location', 'LIKE', '%' . $filters['location'] . '%');
        }

        if (isset($filters['job_type'])) {
            $query->where('job_type', $filters['job_type']);
        }

        if (isset($filters['experience_level'])) {
            $query->where('experience_level', $filters['experience_level']);
        }

        if (isset($filters['salary_min'])) {
            $query->where('salary_max', '>=', $filters['salary_min']);
        }

        if (isset($filters['salary_max'])) {
            $query->where('salary_min', '<=', $filters['salary_max']);
        }

        if (isset($filters['remote'])) {
            $query->where('remote', $filters['remote']);
        }

        return $query;
    }
}