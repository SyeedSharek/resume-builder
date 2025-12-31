<?php

namespace App\Http\Controllers\Instructor;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CertificateIssue;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CertificateController extends Controller
{
    public function index()
    {
        return view('backend.instructor.certificates.index');
    }

    public function data(Request $request)
    {
        $certificates = CertificateIssue::with(['user', 'course'])
            ->whereHas('course', function ($query) {
                $query->where('instructor_id', auth()->id());
            })
            ->select('certificate_issues.*');

        return DataTables::of($certificates)
            ->addIndexColumn()
            ->addColumn('student_name', function ($certificate) {
                return $certificate->user->name ?? 'N/A';
            })
            ->addColumn('course_title', function ($certificate) {
                return $certificate->course->title ?? 'N/A';
            })
            ->addColumn('status', function ($certificate) {
                return $certificate->status_badge;
            })
            ->addColumn('issued_date', function ($certificate) {
                return $certificate->issued_at ? $certificate->issued_at->format('M d, Y') : 'Not issued';
            })
            ->addColumn('action', function ($certificate) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('instructor.certificates.show', $certificate->id) . '" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>';
                $actions .= '<a href="' . route('instructor.certificates.edit', $certificate->id) . '" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>';
                $actions .= '<button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCertificate(' . $certificate->id . ')" title="Delete"><i class="bi bi-trash"></i></button>';
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        // $enrollments = Enrollment::with('user')->get();
          $enrollments = Enrollment::with('user')
          ->where('status', 'completed')
        ->whereIn('course_id', $courses->pluck('id'))
        ->get()
        ->unique('user_id') // keep only one enrollment per user
        ->values();


        return view('backend.instructor.certificates.create', compact('courses','enrollments'));
    }

    public function store(Request $request)
    {


        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'status' => 'required|in:pending,issued,revoked'
        ]);

        // Verify course belongs to instructor
        $course = Course::where('id', $request->course_id)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();

        // Verify student is enrolled in the course
        $enrollment = Enrollment::where('user_id', $request->user_id)
            ->where('course_id', $request->course_id)
            ->firstOrFail();

        $certificate = CertificateIssue::create([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'certificate_path' => 'certificates/' . Str::uuid() . '.pdf',
            'certificate_number' => 'CERT-' . strtoupper(Str::random(8)),
            'status' => $request->status,
            'issued_at' => $request->status === 'issued' ? now() : null
        ]);

        return redirect()->route('instructor.certificates.index')
            ->with('success', 'Certificate created successfully!');
    }

    public function show($id)
    {
        $certificate = CertificateIssue::with(['user', 'course'])->findOrFail($id);

        // Verify certificate belongs to instructor's course
        if ($certificate->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        return view('backend.instructor.certificates.show', compact('certificate'));
    }

    public function edit($id)
    {
        $certificate = CertificateIssue::with(['user', 'course'])->findOrFail($id);

        // Verify certificate belongs to instructor's course
        if ($certificate->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.certificates.edit', compact('certificate', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $certificate = CertificateIssue::with(['user', 'course'])->findOrFail($id);

        // Verify certificate belongs to instructor's course
        if ($certificate->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,issued,revoked'
        ]);

        $certificate->update([
            'status' => $request->status,
            'issued_at' => $request->status === 'issued' && !$certificate->issued_at ? now() : $certificate->issued_at
        ]);

        return redirect()->route('instructor.certificates.index')
            ->with('success', 'Certificate updated successfully!');
    }

    public function destroy($id)
    {
        $certificate = CertificateIssue::with(['user', 'course'])->findOrFail($id);

        // Verify certificate belongs to instructor's course
        if ($certificate->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $certificate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Certificate deleted successfully!'
        ]);
    }

    public function downloadPdf($id)
    {
        $certificate = CertificateIssue::with(['user', 'course'])->findOrFail($id);

        // Verify certificate belongs to instructor's course
        if ($certificate->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        return view('backend.instructor.certificates.pdf', compact('certificate'));
    }

    /**
     * Get students enrolled in a specific course (AJAX endpoint)
     */
    public function getCourseStudents($courseId)
    {
        $course = Course::where('id', $courseId)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();

        $students = User::whereHas('enrollments', function($query) use ($courseId) {
            $query->where('course_id', $courseId);
        })->get(['id', 'name', 'email']);

        return response()->json($students);
    }
}
