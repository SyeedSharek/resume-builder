<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    /**
     * Ensure the authenticated customer owns this skill.
     */
    private function authorizeSkill(Skill $skill): void
    {
        if ($skill->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Validation rules aligned to skills table migration.
     */
    private function validationRules(bool $isUpdate = false): array
    {
        return [
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:255',
            'proficiency' => ['required', Rule::in(['beginner', 'intermediate', 'advanced', 'expert'])],
            'description' => 'nullable|string',
        ];
    }

    /**
     * List skills for the authenticated customer.
     */
    public function index()
    {
        $skills = Skill::where('user_id', Auth::id())
            ->latest()
            ->get();

        $reuseSkills = [];

        /* Example categories response:
        {
                "id": 7,
                "name": "AI & Machine Learning"
            },
            {
                "id": 3,
                "name": "Backend Development"
            },
        */
        $categories = Category::where('type', 'skill')->orderBy('name')->select('id', 'name')->get();
        return view('frontend.customer.dashboard.skills.list', compact('skills', 'reuseSkills', 'categories'));
    }

    /**
     * Return suggested skills published by admin (user_id = 1) for reuse.
     *
     * This endpoint is intentionally public to the authenticated customer so the frontend
     * can fetch admin-provided suggested skills via AJAX.
     */
    public function suggestions(): JsonResponse
    {
        $skills = Skill::where('user_id', 1)
            ->latest()
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'category' => $s->category,
                    'category_id' => $s->category_id,
                    'proficiency' => $s->proficiency,
                    'description' => $s->description,
                ];
            });

        return response()->json([
            'status' => 'success',
            'skills' => $skills,
        ]);
    }

    /**
     * Store a new skill (AJAX).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->validationRules());

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated          = $validator->validated();
        $userId             = Auth::id();
        $normalizedCategory = ! empty($validated['category']) ? Str::title($validated['category']) : null;

        // Resolve category id for duplicate checks (do not create a Category here)
        $categoryModel = null;
        $categoryId    = null;
        if ($normalizedCategory) {
            $categoryModel = Category::where('type', 'skill')->where('name', $normalizedCategory)->first();
            $categoryId    = $categoryModel ? $categoryModel->id : null;
        }

        // Enforce unique pair (name, category) for the authenticated user only
        $duplicateQuery = Skill::where('user_id', $userId)
            ->where('name', $validated['name']);
        if ($categoryId) {
            $duplicateQuery->where('category_id', $categoryId);
        } else {
            $duplicateQuery->whereNull('category_id');
        }
        $duplicatePairExists = $duplicateQuery->exists();

        if ($duplicatePairExists) {
            return response()->json([
                'status' => 'error',
                'errors' => [
                    'name' => ['You already have a skill with the same name and category.'],
                ],
            ], 422);
        }

        // For store, create or resolve the category (user can type a new one)
        $categoryIdToStore = null;
        if ($normalizedCategory) {
            $category = Category::firstOrCreate([
                'name' => $normalizedCategory,
                'type' => 'skill',
            ], [
                'description' => null,
            ]);
            $categoryIdToStore = $category->id;
        }

        $skill = Skill::create([
            'user_id'     => $userId,
            'name'        => $validated['name'],
            'category_id' => $categoryIdToStore,
            'proficiency' => $validated['proficiency'],
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Skill created successfully.',
            'skill'   => $skill,
        ], 201);
    }

    /**
     * Show a single skill (AJAX).
     */
    public function show(Skill $skill): JsonResponse
    {
        $this->authorizeSkill($skill);

        return response()->json($skill);
    }

    /**
     * Update an existing skill (AJAX).
     */
    public function update(Request $request, Skill $skill): JsonResponse
    {
        $this->authorizeSkill($skill);

        $validator = Validator::make($request->all(), $this->validationRules(true));

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated          = $validator->validated();
        $normalizedCategory = array_key_exists('category', $validated)
        ? (! empty($validated['category']) ? Str::title($validated['category']) : null)
        : $skill->category;

        // Determine category id for uniqueness check. If client provided a category value, try to resolve it to an id.
        if (array_key_exists('category', $validated)) {
            if (empty($validated['category'])) {
                $categoryId = null;
            } else {
                $cat        = Category::where('type', 'skill')->where('name', Str::title($validated['category']))->first();
                $categoryId = $cat ? $cat->id : null;
            }
        } else {
            // No category in payload — keep existing skill's category_id for comparison
            $categoryId = $skill->category_id;
        }

        // Enforce unique (name, category) pair for the authenticated user
        if (array_key_exists('name', $validated) || array_key_exists('category', $validated)) {
            $nameForCheck = $validated['name'] ?? $skill->name;
            $pairQuery    = Skill::where('user_id', Auth::id())
                ->where('name', $nameForCheck)
                ->where('id', '!=', $skill->id);

            if ($categoryId) {
                $pairQuery->where('category_id', $categoryId);
            } else {
                $pairQuery->whereNull('category_id');
            }

            $pairExists = $pairQuery->exists();
            if ($pairExists) {
                return response()->json([
                    'status' => 'error',
                    'errors' => [
                        'name' => ['You already have a skill with the same name and category.'],
                    ],
                ], 422);
            }
        }

        // Prepare update payload. Use category_id (resolve name->id without creating new categories here).
        $updateData = [
            'name'        => $validated['name'] ?? $skill->name,
            'proficiency' => $validated['proficiency'] ?? $skill->proficiency,
            'description' => array_key_exists('description', $validated) ? ($validated['description'] ?? null) : $skill->description,
        ];

        // If category provided in payload, resolve to an existing category id (do not auto-create on update).
        if (array_key_exists('category', $validated)) {
            if (empty($validated['category'])) {
                $updateData['category_id'] = null;
            } else {
                $cat                       = Category::where('type', 'skill')->where('name', Str::title($validated['category']))->first();
                $updateData['category_id'] = $cat ? $cat->id : null;
            }
        } else {
            // keep existing category_id
            $updateData['category_id'] = $skill->category_id;
        }

        $skill->update($updateData);

        return response()->json([
            'status'  => 'success',
            'message' => 'Skill updated successfully.',
            'skill'   => $skill->fresh(),
        ]);
    }

    /**
     * Delete a skill (AJAX).
     */
    public function destroy(Skill $skill): JsonResponse
    {
        $this->authorizeSkill($skill);

        $skill->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Skill deleted successfully.',
        ]);
    }

    /**
     * Reorder skills.
     * Note: The skills table does not include an "order" column in the provided migration.
     * This endpoint is kept to satisfy existing frontend calls but does not persist order.
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Reordering is not supported for skills and was not persisted.',
        ]);
    }
}
