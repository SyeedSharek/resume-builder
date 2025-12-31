<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;

class DashboardController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/vendor/dashboard",
     *     tags={"Vendor Services"},
     *     summary="Get vendor dashboard",
     *     description="Retrieve vendor dashboard with jobs, applications, and hiring metrics",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Dashboard data retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="active_jobs", type="integer", example=15),
     *                 @OA\Property(property="total_applications", type="integer", example=234),
     *                 @OA\Property(property="shortlisted_candidates", type="integer", example=45),
     *                 @OA\Property(property="interviews_scheduled", type="integer", example=12),
     *                 @OA\Property(property="hires_made", type="integer", example=8)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $data = [
            'active_jobs' => 15,
            'total_applications' => 234,
            'shortlisted_candidates' => 45,
            'interviews_scheduled' => 12,
            'hires_made' => 8,
            'recent_applications' => [],
        ];

        return $this->success($data, 'Dashboard data retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/vendor/dashboard/stats",
     *     tags={"Vendor Services"},
     *     summary="Get vendor statistics",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Statistics retrieved successfully")
     * )
     */
    public function stats(Request $request)
    {
        $data = [
            'hiring_metrics' => [
                'application_to_hire_ratio' => 15.2,
                'average_time_to_hire' => 18,
                'interview_success_rate' => 67,
            ],
            'job_performance' => [
                'most_viewed_job' => 'Senior Developer',
                'highest_application_job' => 'Marketing Manager',
                'average_applications_per_job' => 23,
            ],
        ];

        return $this->success($data, 'Statistics retrieved successfully');
    }
}