<?php
namespace App\Http\Controllers\Instructor;

use App\Exports\CoursesExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = CourseCategory::orderBy('name')->get();
        return view('backend.instructor.courses.index', compact('categories'));
    }

    public function getCourseData(Request $request)
    {
        try {
            $instructorId = auth()->id();

            if (! $instructorId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            Log::info('Instructor ID: ' . $instructorId);

            // Get the query builder, filtering by instructor
            $query = Course::with('courseCategory')->where('instructor_id', $instructorId);

            // Apply filters
            if ($request->filled('category')) {
                $query->where('course_category_id', $request->category);
            }

            if ($request->filled('status')) {
                $query->where('is_published', $request->status);
            }

            Log::info('Courses query: ' . $query->toSql());

            $courses = $query->get();
            Log::info('Found courses count: ' . $courses->count());
            
            return DataTables::of($query)
                ->addColumn('category_name', function (Course $course) {
                    return $course->courseCategory ? $course->courseCategory->name : 'N/A';
                })
                ->addColumn('actions', function (Course $course) {
                    $editUrl   = route('instructor.courses.edit', $course->id);
                    $showUrl   = route('instructor.courses.show', $course->id);

                    return '
                        <div class="btn-group" role="group">
                            <a href="' . $showUrl . '" class="btn btn-info btn-sm">View</a>
                            <a href="' . $editUrl . '" class="btn btn-warning btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-course-id="' . $course->id . '" data-course-name="' . htmlspecialchars($course->title) . '">Delete</button>
                        </div>
                    ';
                })
                ->editColumn('price', function (Course $course) {
                    return '$' . number_format($course->price, 2);
                })
                ->editColumn('is_published', function (Course $course) {
                    return $course->is_published ?
                    '<span class="badge bg-success">Published</span>' :
                    '<span class="badge bg-secondary">Draft</span>';
                })
                ->editColumn('created_at', function (Course $course) {
                    return $course->created_at->format('M d, Y');
                })
                ->rawColumns(['actions', 'is_published'])
                ->make(true);

        } catch (\Exception $e) {
            Log::error('DataTables error in getCourseData: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'An error occurred while processing the data: ' . $e->getMessage()
            ], 200);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = CourseCategory::all();
        return view('backend.instructor.courses.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_category_id' => 'required|exists:course_categories,id',
            'title'              => 'required|string|max:255',
            'short_description'  => 'nullable|string',
            'description'        => 'required|string',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'level'              => 'required|in:Beginner,Intermediate,Advanced',
            'duration'           => 'nullable|integer|min:1',
            'price'              => 'required|numeric|min:0|max:999999.99',
            'discount_price'     => 'nullable|numeric|min:0|max:999999.99|lt:price',
            'enrollments'        => 'nullable|integer|min:0',
            'rating'             => 'nullable|numeric|min:0|max:5',
            'is_published'       => 'sometimes|boolean',
            'is_premium'         => 'sometimes|boolean',
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $imageName = time() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/courses'), $imageName);
            $validatedData['thumbnail'] = 'images/courses/' . $imageName;
        }

        // Generate slug
        $validatedData['slug'] = Str::slug($validatedData['title']) . '-' . uniqid();

        // Set instructor_id and created_by
        $validatedData['instructor_id'] = auth()->id();
        $validatedData['created_by']    = auth()->id();

        // Handle checkbox values
        $validatedData['is_published'] = $request->has('is_published') ? true : false;
        $validatedData['is_premium'] = $request->has('is_premium') ? true : false;

        Course::create($validatedData);

        return redirect()->route('instructor.courses.index')->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();
        return view('backend.instructor.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();
        $categories = CourseCategory::all();
        return view('backend.instructor.courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', auth()->id())
            ->firstOrFail();

        $validatedData = $request->validate([
            'course_category_id' => 'required|exists:course_categories,id',
            'title'              => 'required|string|max:255',
            'short_description'  => 'nullable|string',
            'description'        => 'required|string',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'level'              => 'required|in:Beginner,Intermediate,Advanced',
            'duration'           => 'nullable|integer|min:1',
            'price'              => 'required|numeric|min:0|max:999999.99',
            'discount_price'     => 'nullable|numeric|min:0|max:999999.99|lt:price',
            'enrollments'        => 'nullable|integer|min:0',
            'rating'             => 'nullable|numeric|min:0|max:5',
            'is_published'       => 'sometimes|boolean',
            'is_premium'         => 'sometimes|boolean',
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($course->thumbnail && file_exists(public_path($course->thumbnail))) {
                unlink(public_path($course->thumbnail));
            }

            $imageName = time() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/courses'), $imageName);
            $validatedData['thumbnail'] = 'images/courses/' . $imageName;
        }

        // Generate slug if title changed
        if ($validatedData['title'] !== $course->title) {
            $validatedData['slug'] = Str::slug($validatedData['title']) . '-' . uniqid();
        }

        // Handle checkbox values
        $validatedData['is_published'] = $request->has('is_published') ? true : false;
        $validatedData['is_premium'] = $request->has('is_premium') ? true : false;

        $course->update($validatedData);

        return redirect()->route('instructor.courses.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Course not found.'], 404);
            }
            return redirect()->route('instructor.courses.index')->with('error', 'Course not found.');
        }

        // Check if course belongs to instructor
        if ($course->instructor_id != auth()->id()) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
            }
            return redirect()->route('instructor.courses.index')->with('error', 'Access denied.');
        }

        // Delete thumbnail if exists
        if ($course->thumbnail && file_exists(public_path($course->thumbnail))) {
            unlink(public_path($course->thumbnail));
        }

        $course->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Course deleted successfully!']);
        }

        return redirect()->route('instructor.courses.index')->with('success', 'Course deleted successfully!');
    }

    public function togglePublish(string $id)
    {
        $course = Course::find($id);

        if (!$course || $course->instructor_id != auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Course not found or access denied.'], 404);
        }

        $course->is_published = !$course->is_published;
        $course->save();

        $status = $course->is_published ? 'published' : 'unpublished';
        
        return response()->json([
            'success' => true, 
            'message' => "Course {$status} successfully!",
            'is_published' => $course->is_published
        ]);
    }

    public function export(string $type)
    {
        $instructorId = auth()->id();
        $courses      = Course::where('instructor_id', $instructorId)->get();

        if ($type == 'csv') {
            return Excel::download(new CoursesExport($courses), 'courses.csv');
        } elseif ($type == 'xlsx') {
            return Excel::download(new CoursesExport($courses), 'courses.xlsx');
        } elseif ($type == 'pdf') {
            $pdf = Pdf::loadView('backend.instructor.courses.pdf', compact('courses'));
            return $pdf->download('courses.pdf');
        }

        return redirect()->back()->with('error', 'Invalid export type.');
    }

    public function getStudents(Course $course)
    {
        // Verify course belongs to instructor
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $students = \App\Models\CourseEnrollment::where('course_id', $course->id)
            ->with('user')
            ->get()
            ->map(function($enrollment) {
                return [
                    'id' => $enrollment->user->id,
                    'name' => $enrollment->user->name,
                    'email' => $enrollment->user->email
                ];
            });

        return response()->json($students);
    }
}
