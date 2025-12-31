<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;

class DashboardController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/instructor/dashboard",
     *     tags={"Instructor Services"},
     *     summary="Get instructor dashboard",
     *     description="Retrieve instructor dashboard with courses, students, and earnings overview",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Dashboard data retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="total_courses", type="integer", example=8),
     *                 @OA\Property(property="total_students", type="integer", example=245),
     *                 @OA\Property(property="total_earnings", type="number", example=12500),
     *                 @OA\Property(property="pending_payouts", type="number", example=850),
     *                 @OA\Property(property="course_ratings", type="number", example=4.7)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $data = [
            'total_courses' => 8,
            'total_students' => 245,
            'total_earnings' => 12500,
            'pending_payouts' => 850,
            'course_ratings' => 4.7,
            'recent_enrollments' => [],
        ];

        return $this->success($data, 'Dashboard data retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/instructor/dashboard/stats",
     *     tags={"Instructor Services"},
     *     summary="Get instructor statistics",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Statistics retrieved successfully")
     * )
     */
    public function stats(Request $request)
    {
        $data = [
            'monthly_earnings' => [
                'current_month' => 2100,
                'last_month' => 1950,
                'growth' => 7.7,
            ],
            'student_engagement' => [
                'completion_rate' => 78,
                'average_rating' => 4.7,
                'total_reviews' => 156,
            ],
        ];

        return $this->success($data, 'Statistics retrieved successfully');
    }
}