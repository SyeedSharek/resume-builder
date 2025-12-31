<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Models\ResumeTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;

class ResumeController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/customer/resumes",
     *     tags={"Customer Services"},
     *     summary="List user resumes",
     *     description="Get paginated list of user's resumes with search and filtering",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="page", in="query", description="Page number", @OA\Schema(type="integer", example=1)),
     *     @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", example=15)),
     *     @OA\Parameter(name="search", in="query", description="Search term", @OA\Schema(type="string")),
     *     @OA\Parameter(name="template_id", in="query", description="Filter by template", @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Resumes retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Resume")),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="pagination", type="object",
     *                     @OA\Property(property="current_page", type="integer", example=1),
     *                     @OA\Property(property="total", type="integer", example=10)
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = auth()->user()->resumes()->with(['template']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['template_id', 'status']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['title', 'summary']);
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $resumes = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($resumes->through(fn($resume) => new ResumeResource($resume)));
    }

    public function show(Resume $resume)
    {
        $this->authorize('view', $resume);
        return $this->resource(new ResumeResource($resume->load(['template', 'experiences', 'education', 'skills'])));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/customer/resumes",
     *     tags={"Customer Services"},
     *     summary="Create new resume",
     *     description="Create a new resume with personal information and sections",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title", "template_id", "personal_info"},
     *             @OA\Property(property="title", type="string", example="Software Developer Resume"),
     *             @OA\Property(property="template_id", type="integer", example=1),
     *             @OA\Property(property="personal_info", type="object",
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="john@example.com"),
     *                 @OA\Property(property="phone", type="string", example="+1234567890")
     *             ),
     *             @OA\Property(property="summary", type="string", example="Experienced software developer..."),
     *             @OA\Property(property="experiences", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="education", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="skills", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="projects", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Resume created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Resume")
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:resume_templates,id',
            'personal_info' => 'required|array',
            'summary' => 'nullable|string',
            'experiences' => 'array',
            'education' => 'array',
            'skills' => 'array',
            'projects' => 'array'
        ]);

        $validated['user_id'] = auth()->id();
        $resume = Resume::create($validated);

        if (isset($validated['experiences'])) {
            $resume->experiences()->createMany($validated['experiences']);
        }
        
        if (isset($validated['education'])) {
            $resume->education()->createMany($validated['education']);
        }
        
        if (isset($validated['skills'])) {
            $resume->skills()->createMany($validated['skills']);
        }

        return $this->resource(new ResumeResource($resume->load(['template'])), 'Resume created successfully', 201);
    }

    public function update(Request $request, Resume $resume)
    {
        $this->authorize('update', $resume);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'template_id' => 'exists:resume_templates,id',
            'personal_info' => 'array',
            'summary' => 'nullable|string',
            'experiences' => 'array',
            'education' => 'array',
            'skills' => 'array',
            'projects' => 'array'
        ]);

        $resume->update($validated);

        if (isset($validated['experiences'])) {
            $resume->experiences()->delete();
            $resume->experiences()->createMany($validated['experiences']);
        }

        return $this->resource(new ResumeResource($resume), 'Resume updated successfully');
    }

    public function destroy(Resume $resume)
    {
        $this->authorize('delete', $resume);
        $resume->delete();
        return $this->success(null, 'Resume deleted successfully');
    }

    public function duplicate(Resume $resume)
    {
        $this->authorize('view', $resume);
        
        $newResume = $resume->replicate();
        $newResume->title = $resume->title . ' (Copy)';
        $newResume->save();

        // Duplicate related data
        foreach ($resume->experiences as $experience) {
            $newResume->experiences()->create($experience->toArray());
        }

        return $this->resource(new ResumeResource($newResume), 'Resume duplicated successfully', 201);
    }

    public function download(Request $request, Resume $resume)
    {
        $this->authorize('view', $resume);
        
        $format = $request->get('format', 'pdf');
        
        if ($format === 'pdf') {
            $pdf = PDF::loadView('resumes.pdf', compact('resume'));
            return $pdf->download($resume->title . '.pdf');
        }
        
        return $this->error('Unsupported format');
    }

    public function aiOptimize(Request $request, Resume $resume)
    {
        $this->authorize('update', $resume);
        
        $validated = $request->validate([
            'job_description' => 'required|string',
            'optimization_type' => 'required|in:keywords,summary,skills'
        ]);

        // AI optimization logic would go here
        $optimizedContent = $this->performAiOptimization($resume, $validated);
        
        $resume->update($optimizedContent);

        return $this->resource(new ResumeResource($resume), 'Resume optimized successfully');
    }

    public function templates()
    {
        $templates = ResumeTemplate::where('status', 'active')->get();
        return $this->collection($templates, 'Resume templates retrieved successfully');
    }

    private function performAiOptimization($resume, $params)
    {
        // Mock AI optimization - in production, integrate with OpenAI or similar
        return [
            'summary' => 'AI-optimized summary based on job description...',
            'updated_at' => now()
        ];
    }
}