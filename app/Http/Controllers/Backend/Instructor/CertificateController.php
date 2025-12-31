<?php

namespace App\Http\Controllers\Backend\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.certificates.index', compact('courses'));
    }

    public function getStudentsByCourse(Course $course)
    {
        $students = $course->enrollments()->where('status', 'completed')->with('user')->get()->pluck('user');
        return response()->json($students);
    }

    public function issueCertificate(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_id' => 'required|exists:users,id',
        ]);

        $course = Course::find($request->course_id);
        $student = User::find($request->student_id);

        // Logic to generate and store the certificate will be added here.
        // For now, we will just return a view with the certificate data.

        return view('backend.instructor.certificates.show', compact('course', 'student'));
    }
}
