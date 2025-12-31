<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Course;
use App\Models\Certificate;
use Illuminate\Http\Request;
use App\Models\CertificateIssue;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class AssignCertificate extends Controller

{



    public function index()
    {
        $auth_id = auth()->id();

        // 1️⃣ এই instructor এর সব course বের করা
        $courses = Course::where('instructor_id', $auth_id)->get();

        // 2️⃣ ঐ instructor এর সব course এর id গুলো নেওয়া
        $courseIds = $courses->pluck('id')->map(fn($id) => (string) $id); // string এ convert

        // Certificate বের করলাম যেখানে credential_id = course_id
        $certificates = Certificate::with(['user', 'course'])
            ->whereIn('credential_id', $courseIds)
            ->whereHas('course', function ($query) use ($auth_id) {
                $query->where('instructor_id', $auth_id);
            })
            ->get();



        // 4️⃣ view এ পাঠানো
        return view('backend.instructor.certificates.assign', compact('courses', 'certificates'));
    }




    // AJAX call to get students of a course
    public function getCourseStudents(Course $course)
    {
        // Fetch enrolled students
        $students = $course->enrollments()->with('user')->get()->map(function ($enroll) {
            return [
                'id' => $enroll->user->id,
                'name' => $enroll->user->name,
            ];
        });

        return response()->json($students);
    }

    // Store assigned certificate
    public function store(Request $request)
    {

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'students' => 'required|array',
            'name' => 'required|string',
            'issuing_organization' => 'required|string',
            'credential_url' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        try {
            foreach ($request->students as $student_id) {
                Certificate::create([
                    'user_id' => $student_id,
                    'name' => $request->name,
                    'credential_id' => $request->course_id,
                    'issuing_organization' => $request->issuing_organization,
                    'credential_url' => $request->credential_url,
                    'issue_date' => now(),
                    'issued_at' => now(),
                    'expiration_date' => now()->addYear(),
                    'description' => $request->description,
                ]);
            }

            return redirect()->back()->with('success', 'Certificates assigned successfully!');
        } catch (\Exception $e) {
            // Error log file এ লিখে দাও
            Log::error('Certificate store failed: ' . $e->getMessage());
            // Debug friendly response
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }




    public function show($id)
    {
        // Certificate load with user and course
        $certificate = Certificate::with(['user', 'course'])->findOrFail($id);

        return view('backend.instructor.certificates.assign_certificate_show', compact('certificate'));
    }
}
