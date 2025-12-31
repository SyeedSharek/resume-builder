<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EducationController extends Controller
{
    /**
     * Authorization check for education ownership
     */
    private function authorizeEducation(Education $education): void
    {
        if ($education->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Validation rules for education data
     */
    private function validationRules(bool $isUpdate = false): array
    {
        // Frontend uses friendly field names (institution, grade). We'll validate those
        // and map them to DB columns (institution_name, gpa) in store/update.
        $rules = [
            'institution'    => 'required|string|max:255',
            'degree'         => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            // grade from frontend maps to gpa (decimal). Accept numeric or string that can be cast.
            'grade'          => 'nullable|numeric',
            'description'    => 'nullable|string',
            'is_current'     => 'sometimes|boolean',
            'location'       => 'nullable|string|max:255',
            'resume_id'      => 'sometimes|integer|exists:resumes,id',
        ];
    
        return $rules;
    }

    /**
     * Show education list page
     */
    public function index()
    {
        $educations = Education::where('user_id', Auth::id())
            ->orderBy('order')
            ->get();
        return view('frontend.customer.dashboard.educations.list', compact('educations'));
    }

    /**
     * Store a new education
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
    
        $validated = $validator->validated();
        $userId    = Auth::id();
    
        // Map frontend fields to DB columns
        $createData = [
            'user_id'          => $userId,
            'institution_name' => $validated['institution'],
            'degree'           => $validated['degree'],
            'field_of_study'   => $validated['field_of_study'] ?? null,
            'start_date'       => $validated['start_date'],
            'end_date'         => $validated['end_date'] ?? null,
            'gpa'              => isset($validated['grade']) ? (float) $validated['grade'] : null,
            'description'      => $validated['description'] ?? null,
            'is_current'       => isset($validated['is_current']) ? (bool) $validated['is_current'] : false,
            'location'         => $validated['location'] ?? null,
            'resume_id'        => $validated['resume_id'] ?? null,
        ];
    
        // compute order
        $createData['order'] = Education::where('user_id', $userId)->max('order') + 1;
    
        $education = Education::create($createData);
    
        return response()->json([
            'status'    => 'success',
            'message'   => 'Education created successfully.',
            'education' => $education,
        ], 201);
    }

    /**
     * Show single education
     */
    public function show(Education $education): JsonResponse
    {
        $this->authorizeEducation($education);

        return response()->json($education);
    }

    /**
     * Update existing education
     */
    public function update(Request $request, Education $education): JsonResponse
    {
        $this->authorizeEducation($education);
    
        $validator = Validator::make($request->all(), $this->validationRules(true));
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
    
        $validated = $validator->validated();
    
        // Map frontend keys to DB columns for update
        $updateData = [
            'institution_name' => $validated['institution'] ?? $education->institution_name,
            'degree'           => $validated['degree'] ?? $education->degree,
            'field_of_study'   => $validated['field_of_study'] ?? $education->field_of_study,
            'start_date'       => $validated['start_date'] ?? $education->start_date,
            'end_date'         => $validated['end_date'] ?? $education->end_date,
            'gpa'              => array_key_exists('grade', $validated) ? (is_null($validated['grade']) ? null : (float) $validated['grade']) : $education->gpa,
            'description'      => $validated['description'] ?? $education->description,
            'is_current'       => array_key_exists('is_current', $validated) ? (bool) $validated['is_current'] : $education->is_current,
            'location'         => $validated['location'] ?? $education->location,
            'resume_id'        => array_key_exists('resume_id', $validated) ? $validated['resume_id'] : $education->resume_id,
        ];
    
        $education->update($updateData);
    
        return response()->json([
            'status'    => 'success',
            'message'   => 'Education updated successfully.',
            'education' => $education->fresh(),
        ]);
    }

    /**
     * Delete education
     */
    public function destroy(Education $education): JsonResponse
    {
        $this->authorizeEducation($education);

        $education->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Education deleted successfully.',
        ]);
    }

    /**
     * Reorder educations
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer|exists:educations,id',
        ]);

        $userId = Auth::id();
        $ids    = $request->input('order');

        DB::transaction(function () use ($ids, $userId) {
            Education::whereIn('id', $ids)
                ->where('user_id', $userId)
                ->update([
                    'order' => DB::raw('FIELD(id, ' . implode(',', $ids) . ')'),
                ]);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Educations reordered successfully.',
        ]);
    }
}
