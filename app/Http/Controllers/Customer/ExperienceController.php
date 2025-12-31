<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;

class ExperienceController extends Controller
{

    private function authorizeExperience(Experience $experience): void
    {
        if ($experience->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
    public function index()
    {
        $experiences = Experience::where('user_id', Auth::id())
            ->orderBy('order')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('frontend.customer.dashboard.experience.list', compact('experiences'));
    }

    private function validationRules(bool $isUpdate = false): array
    {
        return [
            'job_title'       => ($isUpdate ? 'sometimes' : 'required') . '|string|max:255',
            'company_name'    => ($isUpdate ? 'sometimes' : 'required') . '|string|max:255',
            'location'        => 'sometimes|nullable|string|max:255',
            'start_date'      => ($isUpdate ? 'sometimes' : 'required') . '|date',
            'end_date'        => 'sometimes|nullable|date|after_or_equal:start_date',
            'is_current'      => 'sometimes|boolean',
            'description'     => 'sometimes|nullable|string',
            'employment_type' => 'sometimes|nullable|string|max:255',
            'resume_id'       => 'sometimes|nullable|integer|exists:resumes,id',
        ];
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->validationRules());

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $userId    = Auth::id();

        // Normalize date inputs (support YYYY-MM from month inputs)
        $startDate = $validated['start_date'] ?? null;
        if ($startDate && preg_match('/^\d{4}-\d{2}$/', $startDate)) {
            $startDate .= '-01';
        }
        $endDate = $validated['end_date'] ?? null;
        $isCurrent = (bool)($validated['is_current'] ?? false);
        if ($endDate && preg_match('/^\d{4}-\d{2}$/', $endDate)) {
            $endDate .= '-01';
        }
        if ($isCurrent) {
            $endDate = null;
        }

        $nextOrder = (Experience::where('user_id', $userId)->max('order') ?? 0) + 1;

        $experience = Experience::create([
            'user_id'         => $userId,
            'resume_id'       => $validated['resume_id'] ?? null,
            'job_title'       => $validated['job_title'],
            'company_name'    => $validated['company_name'],
            'location'        => $validated['location'] ?? null,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'is_current'      => $isCurrent,
            'description'     => $validated['description'] ?? null,
            'employment_type' => $validated['employment_type'] ?? null,
            'order'           => $nextOrder,
        ]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Experience created successfully.',
            'experience' => $experience,
        ], 201);
    }


    public function show(Experience $experience): JsonResponse
    {
        $this->authorizeExperience($experience);

        return response()->json($experience);
    }


    public function update(Request $request, Experience $experience): JsonResponse
    {
        $this->authorizeExperience($experience);

        $validator = Validator::make($request->all(), $this->validationRules(true));

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        // Normalize month format to date for incoming values when present
        $startDate = $validated['start_date'] ?? null;
        if ($startDate && preg_match('/^\d{4}-\d{2}$/', $startDate)) {
            $validated['start_date'] = $startDate . '-01';
        }
        $endDate = $validated['end_date'] ?? null;
        if ($endDate && preg_match('/^\d{4}-\d{2}$/', $endDate)) {
            $validated['end_date'] = $endDate . '-01';
        }
        if (array_key_exists('is_current', $validated) && (bool)$validated['is_current'] === true) {
            $validated['end_date'] = null;
        }

        $experience->update([
            'job_title'       => $validated['job_title'] ?? $experience->job_title,
            'company_name'    => $validated['company_name'] ?? $experience->company_name,
            'location'        => $validated['location'] ?? $experience->location,
            'start_date'      => $validated['start_date'] ?? $experience->start_date,
            'end_date'        => array_key_exists('end_date', $validated) ? $validated['end_date'] : $experience->end_date,
            'is_current'      => array_key_exists('is_current', $validated) ? (bool)$validated['is_current'] : $experience->is_current,
            'description'     => $validated['description'] ?? $experience->description,
            'employment_type' => $validated['employment_type'] ?? $experience->employment_type,
            'resume_id'       => array_key_exists('resume_id', $validated) ? $validated['resume_id'] : $experience->resume_id,
        ]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Experience updated successfully.',
            'experience' => $experience->fresh(),
        ]);
    }

    public function destroy(Experience $experience): JsonResponse
    {
        $this->authorizeExperience($experience);

        $experience->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Experience deleted successfully.',
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer|exists:experiences,id',
        ]);

        $userId = Auth::id();
        $ids    = $request->input('order');

        DB::transaction(function () use ($ids, $userId) {
            foreach (array_values($ids) as $index => $id) {
                Experience::where('id', $id)
                    ->where('user_id', $userId)
                    ->update(['order' => $index + 1]);
            }
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Experiences reordered successfully.',
        ]);
    }
}
