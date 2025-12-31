<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;

class DashboardController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/admin/dashboard",
     *     tags={"Admin Management"},
     *     summary="Get admin dashboard data",
     *     description="Retrieve admin dashboard overview with key metrics",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Dashboard data retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Dashboard data retrieved successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="total_users", type="integer", example=1250),
     *                 @OA\Property(property="total_revenue", type="number", example=45000),
     *                 @OA\Property(property="active_subscriptions", type="integer", example=890),
     *                 @OA\Property(property="pending_payouts", type="integer", example=15),
     *                 @OA\Property(property="recent_activities", type="array", @OA\Items(type="object"))
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $data = [
            'total_users' => 1250,
            'total_revenue' => 45000,
            'active_subscriptions' => 890,
            'pending_payouts' => 15,
            'recent_activities' => [],
        ];

        return $this->success($data, 'Dashboard data retrieved successfully');
    }
}