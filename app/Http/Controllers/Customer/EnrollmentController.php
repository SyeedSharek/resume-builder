<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $status = $request->get('status');
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');

        $query = Enrollment::with(['course', 'course.instructor'])
            ->where('user_id', $user->id);

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('course', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        switch ($sort) {
            case 'oldest':
                $query->orderBy('enrolled_at', 'asc');
                break;
            case 'progress':
                $query->orderBy('progress_percentage', 'desc');
                break;
            default:
                $query->orderBy('enrolled_at', 'desc');
        }

        $enrollments = $query->paginate(12);

        $totalEnrollments = Enrollment::where('user_id', $user->id)->count();
        $activeEnrollments = Enrollment::where('user_id', $user->id)->where('status', 'active')->count();
        $completedEnrollments = Enrollment::where('user_id', $user->id)->where('status', 'completed')->count();
        $avgProgress = Enrollment::where('user_id', $user->id)->avg('progress_percentage') ?? 0;

        return view('frontend.customer.enrollments.index', compact(
            'enrollments',
            'totalEnrollments',
            'activeEnrollments',
            'completedEnrollments',
            'avgProgress'
        ));
    }

    public function show($id)
    {
        $user = Auth::user();
        $enrollment = Enrollment::with(['course.instructor', 'course.courseCategory', 'course.lessons'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        $certificateId = Certificate::where('user_id', $user->id)
            ->where('credential_id', $enrollment->course_id)
            ->pluck('id')
            ->first();





        return view('frontend.customer.enrollments.show', compact('enrollment', 'certificateId'));
    }

    public function search(Request $request)
    {
        $user = Auth::user();
        $query = $request->get('q', '');

        $enrollments = Enrollment::with(['course'])
            ->where('user_id', $user->id)
            ->whereHas('course', function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get()
            ->map(function ($enrollment) {
                return [
                    'id' => $enrollment->id,
                    'course_title' => $enrollment->course->title ?? 'N/A',
                    'status' => $enrollment->status,
                    'progress' => $enrollment->progress_percentage,
                    'enrolled_date' => $enrollment->enrolled_at->format('M d, Y')
                ];
            });

        return response()->json($enrollments);
    }

    public function export(Request $request)
    {
        $user = Auth::user();

        $enrollments = Enrollment::with(['course'])
            ->where('user_id', $user->id)
            ->orderBy('enrolled_at', 'desc')
            ->get();

        $data = $enrollments->map(function ($enrollment) {
            return [
                'Course Title' => $enrollment->course->title ?? 'N/A',
                'Status' => ucfirst($enrollment->status),
                'Progress' => $enrollment->progress_percentage . '%',
                'Enrolled Date' => $enrollment->enrolled_at->format('Y-m-d'),
                'Completed Date' => $enrollment->completed_at ? $enrollment->completed_at->format('Y-m-d') : 'N/A'
            ];
        });

        return response()->json([
            'data' => $data,
            'filename' => 'enrollments_' . date('Y-m-d') . '.json'
        ]);
    }

    public function unenroll(Request $request, $id)
    {
        $user = Auth::user();
        $enrollment = Enrollment::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $enrollment->update(['status' => 'cancelled']);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Successfully unenrolled from course.']);
        }

        return redirect()->route('customer.enrollments.index')->with('success', 'Successfully unenrolled from course.');
    }
}
