<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.testimonials.index', compact('courses'));
    }

    public function data(Request $request)
    {
        try {
            $query = Testimonial::with(['student', 'course'])
                ->where('instructor_id', auth()->id());

            if ($request->filled('course')) {
                $query->where('course_id', $request->course);
            }
            
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }
            
            if ($request->filled('status')) {
                $query->where('is_approved', $request->status);
            }

            return DataTables::of($query)
                ->addColumn('student_info', function ($testimonial) {
                    $avatar = $testimonial->student_avatar ? asset('storage/' . $testimonial->student_avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->student_name);
                    return '
                        <div class="d-flex align-items-center">
                            <img src="' . $avatar . '" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <div class="fw-semibold">' . e($testimonial->student_name) . '</div>
                                <small class="text-muted">' . e($testimonial->student_position ?? 'Student') . '</small>
                            </div>
                        </div>
                    ';
                })
                ->addColumn('course_title', function ($testimonial) {
                    return $testimonial->course ? $testimonial->course->title : 'General';
                })
                ->addColumn('type_label', function ($testimonial) {
                    return '<span class="badge bg-info">' . e($testimonial->type_label) . '</span>';
                })
                ->addColumn('rating_stars', function ($testimonial) {
                    $stars = '';
                    for ($i = 1; $i <= 5; $i++) {
                        $stars .= $i <= $testimonial->rating ? '<i class="bi bi-star-fill text-warning"></i>' : '<i class="bi bi-star text-muted"></i>';
                    }
                    return $stars;
                })
                ->editColumn('content', function ($testimonial) {
                    return '<div class="testimonial-content">' . e(Str::limit($testimonial->content, 100)) . '</div>';
                })
                ->editColumn('is_approved', function ($testimonial) {
                    return $testimonial->is_approved ? 
                        '<span class="badge bg-success">Approved</span>' : 
                        '<span class="badge bg-warning">Pending</span>';
                })
                ->editColumn('is_featured', function ($testimonial) {
                    return $testimonial->is_featured ? 
                        '<span class="badge bg-primary">Featured</span>' : 
                        '<span class="badge bg-light text-dark">Regular</span>';
                })
                ->editColumn('created_at', function ($testimonial) {
                    return $testimonial->created_at->format('M d, Y');
                })
                ->addColumn('action', function ($testimonial) {
                    $showUrl = route('instructor.testimonials.show', $testimonial->id);
                    $editUrl = route('instructor.testimonials.edit', $testimonial->id);
                    $deleteUrl = route('instructor.testimonials.destroy', $testimonial->id);

                    return '
                        <div class="d-flex gap-1">
                            <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="' . $deleteUrl . '" method="POST" style="display:inline-block;" class="delete-form">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="button" class="btn btn-danger btn-sm delete-btn" 
                                        data-testimonial-name="' . e($testimonial->student_name) . '" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['student_info', 'rating_stars', 'content', 'type_label', 'is_approved', 'is_featured', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.testimonials.create', compact('courses'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'course_id' => 'nullable|exists:courses,id',
                'student_name' => 'required|string|max:255',
                'student_email' => 'required|email|max:255',
                'student_position' => 'nullable|string|max:255',
                'student_company' => 'nullable|string|max:255',
                'content' => 'required|string',
                'type' => 'required|in:saas,instructor,student,course,recruiter_vendor,organization',
                'rating' => 'required|integer|min:1|max:5',
            ]);

            // Verify course belongs to instructor if provided
            if ($validatedData['course_id']) {
                $course = Course::where('id', $validatedData['course_id'])
                               ->where('instructor_id', auth()->id())
                               ->first();
                if (!$course) {
                    return back()->withErrors(['course_id' => 'Invalid course selected.'])->withInput();
                }
            }

            $validatedData['instructor_id'] = auth()->id();
            $validatedData['student_id'] = auth()->id();
            $validatedData['is_featured'] = $request->boolean('is_featured');
            $validatedData['is_approved'] = true;
            $validatedData['approved_at'] = now();
            $validatedData['approved_by'] = auth()->id();

            Testimonial::create($validatedData);

            return redirect()->route('instructor.testimonials.index')
                ->with('success', 'Testimonial created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create testimonial: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Testimonial $testimonial)
    {
        if ($testimonial->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        return view('backend.instructor.testimonials.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial)
    {
        if ($testimonial->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.testimonials.edit', compact('testimonial', 'courses'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        if ($testimonial->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $validatedData = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_position' => 'nullable|string|max:255',
            'student_company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:saas,instructor,student,course,recruiter_vendor,organization',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $validatedData['is_featured'] = $request->boolean('is_featured');

        $testimonial->update($validatedData);

        return redirect()->route('instructor.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $testimonial->delete();

        return redirect()->route('instructor.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }

    public function toggleStatus(Testimonial $testimonial)
    {
        if ($testimonial->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $testimonial->update([
            'is_approved' => !$testimonial->is_approved,
            'approved_at' => !$testimonial->is_approved ? now() : null,
            'approved_by' => !$testimonial->is_approved ? auth()->id() : null,
        ]);

        $status = $testimonial->is_approved ? 'approved' : 'pending';
        return back()->with('success', "Testimonial status updated to {$status}.");
    }
}
