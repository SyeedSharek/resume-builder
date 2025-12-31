<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PayoutController extends Controller
{
    public function index()
    {
        $availableBalance = $this->calculateAvailableBalance();
        $totalPayouts = Payout::where('user_id', auth()->id())->sum('amount');
        $pendingPayouts = Payout::where('user_id', auth()->id())->where('status', 'pending')->sum('amount');
        
        return view('backend.instructor.payouts.index', compact(
            'availableBalance', 'totalPayouts', 'pendingPayouts'
        ));
    }

    public function data(Request $request)
    {
        $payouts = Payout::where('user_id', auth()->id())->select('payouts.*');

        return DataTables::of($payouts)
            ->addIndexColumn()
            ->addColumn('amount_formatted', function ($payout) {
                return '$' . number_format($payout->amount, 2);
            })
            ->addColumn('status', function ($payout) {
                return $payout->status_badge;
            })
            ->addColumn('requested_date', function ($payout) {
                return $payout->requested_at->format('M d, Y');
            })
            ->addColumn('processed_date', function ($payout) {
                return $payout->processed_at ? $payout->processed_at->format('M d, Y') : 'N/A';
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    public function create()
    {
        $availableBalance = $this->calculateAvailableBalance();
        return view('backend.instructor.payouts.create', compact('availableBalance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50|max:' . $this->calculateAvailableBalance(),
            'payment_method' => 'required|string',
            'payment_details' => 'required|string'
        ]);

        Payout::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'requested_at' => now()
        ]);

        return redirect()->route('instructor.payouts.index')
            ->with('success', 'Payout request submitted successfully!');
    }

    private function calculateAvailableBalance()
    {
        $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
        
        $totalRevenue = CourseEnrollment::whereIn('course_id', $instructorCourseIds)
            ->join('courses', 'course_enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price') * 0.80;
            
        $totalPayouts = Payout::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'processing', 'completed'])
            ->sum('amount');
            
        return max(0, $totalRevenue - $totalPayouts);
    }
}
