<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.students.index', compact('courses'));
    }

    public function debug()
    {
        $instructorId = auth()->id();
        $courses = Course::where('instructor_id', $instructorId)->get();
        $enrollments = Enrollment::with(['user', 'course'])
            ->whereIn('course_id', $courses->pluck('id'))
            ->get();

        $allEnrollments = Enrollment::with(['user', 'course'])->get();

        return response()->json([
            'instructor_id' => $instructorId,
            'total_courses' => Course::count(),
            'instructor_courses_count' => $courses->count(),
            'instructor_courses' => $courses->pluck('title', 'id'),
            'total_enrollments' => $allEnrollments->count(),
            'instructor_enrollments_count' => $enrollments->count(),
            'all_enrollment_statuses' => $allEnrollments->pluck('status')->unique()->values(),
            'instructor_enrollments' => $enrollments->map(function ($e) {
                return [
                    'id' => $e->id,
                    'user_id' => $e->user_id,
                    'course_id' => $e->course_id,
                    'user' => $e->user ? $e->user->name : 'No User',
                    'course' => $e->course ? $e->course->title : 'No Course',
                    'status' => $e->status,
                    'created_at' => $e->created_at
                ];
            })
        ]);
    }

    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');

            if ($instructorCourseIds->isEmpty()) {
                return DataTables::of(collect([]))->make(true);
            }

            $query = Enrollment::with(['user', 'course'])
                ->whereIn('course_id', $instructorCourseIds);

            if ($request->filled('course')) {
                $query->where('course_id', $request->course);
            }

            return DataTables::of($query)
                ->addColumn('student_info', function ($enrollment) {
                    $user = $enrollment->user;
                    if (!$user) return 'N/A';


                    $avatar = ($user->profile && $user->profile->profile_photo)
                        ? asset($user->profile->profile_photo)
                        : asset('assets/images/avatar/default-avatar.webp');
                    return '
                        <div class="d-flex align-items-center">
                            <img src="' . $avatar . '" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <div class="fw-semibold">' . e($user->name) . '</div>
                                <small class="text-muted">' . e($user->email) . '</small>
                            </div>
                        </div>
                    ';
                })
                ->addColumn('course_title', function ($enrollment) {
                    return $enrollment->course ? e($enrollment->course->title) : 'N/A';
                })
                ->addColumn('status', function ($enrollment) {
                    $statusClass = match ($enrollment->status) {
                        'approved' => 'bg-success',
                        'pending' => 'bg-warning',
                        'rejected' => 'bg-danger',
                        default => 'bg-secondary'
                    };
                    return '<span class="badge ' . $statusClass . '">' . ucfirst($enrollment->status) . '</span>';
                })
                ->addColumn('progress', function ($enrollment) {
                    if (!$enrollment->course) {
                        return '<span class="text-muted">N/A</span>';
                    }

                    $totalLessons = $enrollment->course->lessons()->count();
                    $completedLessons = 0;

                    if ($totalLessons > 0) {
                        $completedLessons = Progress::where('user_id', $enrollment->user_id)
                            ->where('course_id', $enrollment->course_id)
                            ->where('completed', true)
                            ->count();
                    }

                    $percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

                    return '
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar" role="progressbar" style="width: ' . $percentage . '%">
                                ' . $percentage . '%
                            </div>
                        </div>
                        <small class="text-muted">' . $completedLessons . '/' . $totalLessons . ' lessons</small>
                    ';
                })
                ->editColumn('created_at', function ($enrollment) {
                    return $enrollment->created_at->format('M d, Y');
                })
                ->addColumn('action', function ($enrollment) {
                    $showUrl = route('instructor.students.show', $enrollment->id);

                    return '
                        <div class="d-flex gap-1">
                            <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    ';
                })
                ->rawColumns(['student_info', 'progress', 'status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('StudentController data error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Enrollment $student)
    {
        if ($student->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $student->load(['user', 'course']);

        // Get student progress
        $progress = Progress::where('user_id', $student->user_id)
            ->where('course_id', $student->course_id)
            ->with('lesson')
            ->get();

        return view('backend.instructor.students.show', compact('student', 'progress'));
    }
}
