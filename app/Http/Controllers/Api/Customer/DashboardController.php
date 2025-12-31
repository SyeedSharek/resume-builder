<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;

class DashboardController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/customer/dashboard",
     *     tags={"Customer Services"},
     *     summary="Get customer dashboard",
     *     description="Retrieve customer dashboard overview with profile completion and activity summary",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Dashboard data retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="profile_completion", type="integer", example=85),
     *                 @OA\Property(property="resumes_count", type="integer", example=3),
     *                 @OA\Property(property="applications_count", type="integer", example=12),
     *                 @OA\Property(property="courses_enrolled", type="integer", example=5),
     *                 @OA\Property(property="certificates_earned", type="integer", example=2)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $data = [
            'profile_completion' => 85,
            'resumes_count' => 3,
            'applications_count' => 12,
            'courses_enrolled' => 5,
            'certificates_earned' => 2,
            'recent_activities' => [],
        ];

        return $this->success($data, 'Dashboard data retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/customer/dashboard/stats",
     *     tags={"Customer Services"},
     *     summary="Get customer statistics",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Statistics retrieved successfully")
     * )
     */
    public function stats(Request $request)
    {
        $data = [
            'job_applications' => [
                'total' => 12,
                'pending' => 5,
                'interviewed' => 3,
                'rejected' => 4,
            ],
            'learning_progress' => [
                'courses_completed' => 2,
                'courses_in_progress' => 3,
                'total_hours' => 45,
            ],
        ];

        return $this->success($data, 'Statistics retrieved successfully');
    }
}