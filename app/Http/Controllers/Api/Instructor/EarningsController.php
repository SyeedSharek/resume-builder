<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EarningsController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/instructor/earnings",
     *     tags={"Instructor Services"},
     *     summary="Get instructor earnings overview",
     *     description="Retrieve comprehensive earnings data including total, pending, and paid earnings",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="period",
     *         in="query",
     *         description="Time period for earnings data",
     *         @OA\Schema(type="string", enum={"7d", "30d", "90d", "1y"}, example="30d")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Earnings data retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="total_earnings", type="number", example=15000),
     *                 @OA\Property(property="pending_earnings", type="number", example=2500),
     *                 @OA\Property(property="paid_earnings", type="number", example=12500),
     *                 @OA\Property(property="earnings_by_period", type="array", @OA\Items(type="object")),
     *                 @OA\Property(property="recent_transactions", type="array", @OA\Items(type="object"))
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $period = $request->get('period', '30d');
        
        $data = [
            'total_earnings' => $this->getTotalEarnings(),
            'pending_earnings' => $this->getPendingEarnings(),
            'paid_earnings' => $this->getPaidEarnings(),
            'earnings_by_period' => $this->getEarningsByPeriod($period),
            'recent_transactions' => $this->getRecentTransactions()
        ];

        return $this->success($data, 'Earnings data retrieved successfully');
    }

    public function summary(Request $request)
    {
        $data = [
            'this_month' => $this->getMonthlyEarnings(now()),
            'last_month' => $this->getMonthlyEarnings(now()->subMonth()),
            'this_year' => $this->getYearlyEarnings(now()),
            'average_monthly' => $this->getAverageMonthlyEarnings(),
            'growth_rate' => $this->getGrowthRate()
        ];

        return $this->success($data, 'Earnings summary retrieved successfully');
    }

    public function byCourse(Request $request)
    {
        $courses = auth()->user()->courses()
                              ->withSum(['orders' => function($query) {
                                  $query->where('status', 'completed');
                              }], 'instructor_amount')
                              ->withCount(['orders' => function($query) {
                                  $query->where('status', 'completed');
                              }])
                              ->orderBy('orders_sum_instructor_amount', 'desc')
                              ->get();

        $data = $courses->map(function($course) {
            return [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'total_earnings' => $course->orders_sum_instructor_amount ?? 0,
                'total_sales' => $course->orders_count ?? 0,
                'average_per_sale' => $course->orders_count > 0 
                    ? round(($course->orders_sum_instructor_amount ?? 0) / $course->orders_count, 2) 
                    : 0
            ];
        });

        return $this->success($data, 'Earnings by course retrieved successfully');
    }

    private function getTotalEarnings()
    {
        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->sum('instructor_amount');
    }

    private function getPendingEarnings()
    {
        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->where('payout_status', 'pending')
                    ->sum('instructor_amount');
    }

    private function getPaidEarnings()
    {
        return Payout::where('instructor_id', auth()->id())
                     ->where('status', 'paid')
                     ->sum('amount');
    }

    private function getEarningsByPeriod($period)
    {
        $days = match($period) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 90,
            '1y' => 365,
            default => 30
        };

        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->where('created_at', '>=', now()->subDays($days))
                    ->select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('SUM(instructor_amount) as earnings'),
                        DB::raw('COUNT(*) as sales')
                    )
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
    }

    private function getRecentTransactions()
    {
        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->with(['course', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function($order) {
                        return [
                            'id' => $order->id,
                            'course_title' => $order->course->title,
                            'student_name' => $order->user->name,
                            'amount' => $order->instructor_amount,
                            'date' => $order->created_at->toDateString(),
                            'payout_status' => $order->payout_status
                        ];
                    });
    }

    private function getMonthlyEarnings($date)
    {
        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('instructor_amount');
    }

    private function getYearlyEarnings($date)
    {
        return Order::whereHas('course', function($query) {
                        $query->where('instructor_id', auth()->id());
                    })
                    ->where('status', 'completed')
                    ->whereYear('created_at', $date->year)
                    ->sum('instructor_amount');
    }

    private function getAverageMonthlyEarnings()
    {
        $monthlyEarnings = Order::whereHas('course', function($query) {
                                    $query->where('instructor_id', auth()->id());
                                })
                                ->where('status', 'completed')
                                ->where('created_at', '>=', now()->subYear())
                                ->select(
                                    DB::raw('YEAR(created_at) as year'),
                                    DB::raw('MONTH(created_at) as month'),
                                    DB::raw('SUM(instructor_amount) as earnings')
                                )
                                ->groupBy('year', 'month')
                                ->get();

        return $monthlyEarnings->count() > 0 
            ? round($monthlyEarnings->avg('earnings'), 2) 
            : 0;
    }

    private function getGrowthRate()
    {
        $thisMonth = $this->getMonthlyEarnings(now());
        $lastMonth = $this->getMonthlyEarnings(now()->subMonth());

        if ($lastMonth == 0) {
            return $thisMonth > 0 ? 100 : 0;
        }

        return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2);
    }
}