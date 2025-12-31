<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CertificationController extends Controller
{
    /**
     * Authorization check for certificate ownership
     */
    private function authorizeCertificate(Certificate $certificate): void
    {

        if ($certificate->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Validation rules for certificate data
     */
    private function validationRules(bool $isUpdate = false): array
    {
        $rules = [
            'name'                 => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'issue_date'           => 'required|date',
            'expiration_date'      => 'nullable|date|after_or_equal:issue_date',
            'credential_id'        => 'nullable|string|max:255',
            'credential_url'       => 'nullable|url|max:1000',
            'description'          => 'nullable|string',
            'visible'              => 'sometimes|boolean',
        ];

        return $rules;
    }

    /**
     * Show certifications list page
     */
    public function index()
    {
        $certifications = Certificate::where('user_id', Auth::id())
            ->orderBy('order')
            ->get();

        return view('frontend.page.dashboard.dashboard-certification', compact('certifications'));
    }

    /**
     * Store a new certification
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

        $data            = $validator->validated();
        $data['user_id'] = Auth::id();
        $data['order']   = Certificate::where('user_id', $data['user_id'])->max('order') + 1;

        $certificate = Certificate::create($data);

        return response()->json([
            'status'      => 'success',
            'message'     => 'Certificate created successfully.',
            'certificate' => $certificate,
        ], 201);
    }

    /**
     * Show single certificate
     */
    public function show(Certificate $certificate): JsonResponse
    {
        $this->authorizeCertificate($certificate);

        return response()->json($certificate);
    }

    /**
     * Update existing certification
     */
    public function update(Request $request, Certificate $certificate): JsonResponse
    {
        $this->authorizeCertificate($certificate);

        $validator = Validator::make($request->all(), $this->validationRules(true));

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $certificate->update($validator->validated());

        return response()->json([
            'status'      => 'success',
            'message'     => 'Certificate updated successfully.',
            'certificate' => $certificate->fresh(),
        ]);
    }

    /**
     * Delete certification
     */
    public function destroy(Certificate $certificate): JsonResponse
    {
        $this->authorizeCertificate($certificate);

        $certificate->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Certificate deleted successfully.',
        ]);
    }

    /**
     * Reorder certificates
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer|exists:certificates,id',
        ]);

        $userId = Auth::id();
        $ids    = $request->input('order');

        DB::transaction(function () use ($ids, $userId) {
            Certificate::whereIn('id', $ids)
                ->where('user_id', $userId)
                ->update([
                    'order' => DB::raw('FIELD(id, ' . implode(',', $ids) . ')'),
                ]);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Certificates reordered successfully.',
        ]);
    }
}
