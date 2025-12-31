<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Resume;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    private function authorizeEducation(Project $education): void
    {
        if ($education->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }


    private function validationRules(?int $id = null): array
    {
        return [
            // Foreign Keys

            'user_id'   => ['required', 'integer', 'exists:users,id'],

            // Project Core Info
            'title'       => ['required', 'string', 'max:255'],

            'description' => ['nullable', 'string'],
            'role'        => ['nullable', 'string', 'max:255'],

            // JSON field
            'technologies' => ['nullable', 'json'],

            // Dates
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],

            // Enum status
            'status' => ['required', Rule::in(['planned', 'in_progress', 'completed', 'on_hold', 'cancelled'])],

            // Links & Media
            'link'        => ['nullable', 'url', 'max:255'],
            'cover_image' => ['nullable', 'string', 'max:255'],

            // Visibility
            'is_public' => ['boolean'],
        ];
    }


    public function index()
    {
        $projects = Project::where('user_id', Auth::id())
            ->get();
        return view('frontend.customer.dashboard.projects.list', compact('projects'));
    }



    public function store(Request $request): JsonResponse
    {
        // 1️⃣ ভ্যালিডেশন
        $validator = Validator::make($request->all(), $this->validationRules());

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $userId = Auth::id();

        // 2️⃣ আগে চেক করবো এই ইউজারের কোনো resume আছে কিনা
        $resume = Resume::where('user_id', $userId)->first();

        if (!$resume) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You must create a resume before adding a project.',
            ], 404);
        }

        // 2️⃣ ফ্রন্টএন্ড ফিল্ড ম্যাপ করা DB কলামগুলোতে
        $createData = [
            'user_id'      => $userId,
            'title'        => $validated['title'],
           'slug'         => Str::slug($validated['title']),
            'description'  => $validated['description'] ?? null,
            'role'         => $validated['role'] ?? null,
            'technologies' => $validated['technologies'] ?? null,
            'start_date'   => $validated['start_date'] ?? null,
            'end_date'     => $validated['end_date'] ?? null,
            'status'       => $validated['status'] ?? 'completed',
            'link'         => $validated['link'] ?? null,
            'cover_image'  => $validated['cover_image'] ?? null,
            'is_public'    => isset($validated['is_public']) ? (bool) $validated['is_public'] : true,
        ];


        // 4️⃣ Project তৈরি
        $project = Project::create($createData);

        // 5️⃣ Json response
        return response()->json([
            'status'  => 'success',
            'message' => 'Project created successfully.',
            'project' => $project,
        ], 201);
    }



    public function show(Project $project): JsonResponse
    {
        $this->authorizeEducation($project);

        return response()->json($project);
    }


    public function destroy(Project $project): JsonResponse
    {
        $this->authorizeEducation($project);

        $project->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Project deleted successfully.',
        ]);
    }


    public function update(Request $request, Project $project): JsonResponse
    {
        // অনুমতি চেক (optional, যদি policy থাকে)
        // $this->authorizeProject($project);

        // ভ্যালিডেশন
        $validator = Validator::make($request->all(), $this->validationRules($project->id));

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $userId = Auth::id();

        // ফ্রন্টএন্ড ফিল্ডগুলো DB কলামে ম্যাপ করা
        $updateData = [
            'user_id'      => $userId, // owner update
            'title'        => $validated['title'] ?? $project->title,
             'slug'         => Str::slug($validated['title']),
            'description'  => $validated['description'] ?? $project->description,
            'role'         => $validated['role'] ?? $project->role,
            'technologies' => $validated['technologies'] ?? $project->technologies,
            'start_date'   => $validated['start_date'] ?? $project->start_date,
            'end_date'     => $validated['end_date'] ?? $project->end_date,
            'status'       => $validated['status'] ?? $project->status,
            'link'         => $validated['link'] ?? $project->link,
            'cover_image'  => $validated['cover_image'] ?? $project->cover_image,
            'is_public'    => array_key_exists('is_public', $validated) ? (bool) $validated['is_public'] : $project->is_public,
        ];

        // Project আপডেট
        $project->update($updateData);

        return response()->json([
            'status'  => 'success',
            'message' => 'Project updated successfully.',
            'project' => $project->fresh(),
        ]);
    }
}
