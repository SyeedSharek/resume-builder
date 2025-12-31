<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\CertificateIssue;
use App\Models\DiscussionForum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $instructorId = auth()->id();
        
        // Basic stats
        $totalCourses = Course::where('instructor_id', $instructorId)->count();
        $totalStudents = CourseEnrollment::whereHas('course', function($q) use ($instructorId) {
            $q->where('instructor_id', $instructorId);
        })->distinct('user_id')->count();
        
        $totalRevenue = CourseEnrollment::whereHas('course', function($q) use ($instructorId) {
            $q->where('instructor_id', $instructorId);
        })->join('courses', 'course_enrollments.course_id', '=', 'courses.id')
        ->sum('courses.price');
        
        $avgRating = Course::where('instructor_id', $instructorId)->avg('rating') ?? 0;
        
        // Course performance
        $courseStats = Course::where('instructor_id', $instructorId)
            ->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();
            
        // Monthly enrollments
        $monthlyEnrollments = CourseEnrollment::whereHas('course', function($q) use ($instructorId) {
            $q->where('instructor_id', $instructorId);
        })->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();
        
        return view('backend.instructor.analytics.index', compact(
            'totalCourses', 'totalStudents', 'totalRevenue', 'avgRating',
            'courseStats', 'monthlyEnrollments'
        ));
    }

    public function data(Request $request)
    {
        $instructorId = auth()->id();
        
        return response()->json([
            'courses' => Course::where('instructor_id', $instructorId)->count(),
            'students' => CourseEnrollment::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->distinct('user_id')->count(),
            'assignments' => Assignment::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->count(),
            'quizzes' => Quiz::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->count(),
            'certificates' => CertificateIssue::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->where('status', 'issued')->count(),
            'discussions' => DiscussionForum::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })->whereNull('parent_id')->count()
        ]);
    }
}
