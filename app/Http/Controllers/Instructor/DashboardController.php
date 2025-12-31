<?php
namespace App\Http\Controllers\Instructor;

use App\Models\Course;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $instructorId = Auth::id();
           $totalCourses = Course::where('instructor_id', Auth::id())->count();
             $enrollments = Enrollment::whereIn(
            'course_id',
            Course::where('instructor_id', $instructorId)->pluck('id')
        )->get();

        // মোট student সংখ্যা (unique)
        $totalStudents = $enrollments->unique('user_id')->count();


        return view('backend.instructor.dashboard.index',compact('totalCourses','totalStudents'));
    }
}
