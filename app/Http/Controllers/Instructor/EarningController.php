<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Course;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class EarningController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        
        // Calculate earnings summary
        $totalEarnings = $this->calculateTotalEarnings();
        $monthlyEarnings = $this->calculateMonthlyEarnings();
        $pendingEarnings = $this->calculatePendingEarnings();
        $availableBalance = $this->calculateAvailableBalance();
        
        return view('backend.instructor.earnings.index', compact(
            'courses', 'totalEarnings', 'monthlyEarnings', 'pendingEarnings', 'availableBalance'
        ));
    }

    public function data(Request $request)
    {
        $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
        
        $enrollments = \App\Models\CourseEnrollment::with(['user', 'course'])
            ->whereIn('course_id', $instructorCourseIds);

        if ($request->filled('course')) {
            $enrollments->where('course_id', $request->course);
        }

        if ($request->filled('date_from')) {
            $enrollments->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $enrollments->whereDate('created_at', '<=', $request->date_to);
        }

        return DataTables::of($enrollments)
            ->addColumn('customer_name', function ($enrollment) {
                return $enrollment->user->name ?? 'N/A';
            })
            ->addColumn('course_title', function ($enrollment) {
                return $enrollment->course->title ?? 'N/A';
            })
            ->addColumn('gross_amount', function ($enrollment) {
                return '$' . number_format($enrollment->course->price ?? 0, 2);
            })
            ->addColumn('commission', function ($enrollment) {
                $commission = ($enrollment->course->price ?? 0) * 0.20;
                return '$' . number_format($commission, 2);
            })
            ->addColumn('net_earnings', function ($enrollment) {
                $netEarnings = ($enrollment->course->price ?? 0) * 0.80;
                return '$' . number_format($netEarnings, 2);
            })
            ->editColumn('created_at', function ($enrollment) {
                return $enrollment->created_at->format('M d, Y');
            })
            ->addColumn('status', function ($enrollment) {
                return '<span class="badge bg-success">Completed</span>';
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    private function calculateTotalEarnings()
    {
        $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
        
        $totalRevenue = \App\Models\CourseEnrollment::whereIn('course_id', $instructorCourseIds)
            ->join('courses', 'course_enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price');
        
        return $totalRevenue * 0.80;
    }

    private function calculateMonthlyEarnings()
    {
        $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
        
        $monthlyRevenue = \App\Models\CourseEnrollment::whereIn('course_id', $instructorCourseIds)
            ->whereMonth('course_enrollments.created_at', Carbon::now()->month)
            ->whereYear('course_enrollments.created_at', Carbon::now()->year)
            ->join('courses', 'course_enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price');
        
        return $monthlyRevenue * 0.80;
    }

    private function calculatePendingEarnings()
    {
        return 0; // No pending concept with enrollments
    }

    private function calculateAvailableBalance()
    {
        // This would typically subtract any pending payouts
        return $this->calculateTotalEarnings() - $this->calculatePendingEarnings();
    }
}