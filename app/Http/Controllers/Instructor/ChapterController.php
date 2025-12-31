<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.chapters.index', compact('courses'));
    }

    /**
     * Get chapter data for Yajra DataTables.
     */
    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
            
            $query = Chapter::with(['course'])
                ->whereIn('course_id', $instructorCourseIds);

            if ($request->filled('course')) {
                $query->where('course_id', $request->course);
            }
            
            if ($request->filled('status')) {
                $query->where('is_published', $request->status);
            }

            return DataTables::of($query)
            ->addColumn('course_title', function ($chapter) {
                return $chapter->course ? $chapter->course->title : 'No Course';
            })
            ->editColumn('is_published', function ($chapter) {
                return $chapter->is_published ? 
                    '<span class="badge bg-success status-badge">Published</span>' : 
                    '<span class="badge bg-secondary status-badge">Draft</span>';
            })
            ->editColumn('created_at', function ($chapter) {
                return $chapter->created_at->format('M d, Y');
            })
            ->addColumn('action', function ($chapter) {
                $showUrl = route('instructor.chapters.show', $chapter->id);
                $editUrl = route('instructor.chapters.edit', $chapter->id);
                $deleteUrl = route('instructor.chapters.destroy', $chapter->id);

                return '
                    <div class="action-buttons d-flex gap-1">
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
                                    data-chapter-name="' . e($chapter->title) . '" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['is_published', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            Log::error('Chapter DataTables error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.chapters.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
            'is_published' => 'sometimes|boolean',
        ]);

        // Verify course belongs to instructor
        $course = Course::where('id', $validatedData['course_id'])
                       ->where('instructor_id', auth()->id())
                       ->firstOrFail();

        // Set defaults
        $validatedData['is_published'] = $request->has('is_published');
        $validatedData['created_by'] = auth()->id();
        $validatedData['updated_by'] = auth()->id();
        
        // Auto-set order if not provided
        if (!isset($validatedData['order'])) {
            $validatedData['order'] = Chapter::where('course_id', $validatedData['course_id'])->max('order') + 1;
        }

        Chapter::create($validatedData);

        return redirect()->route('instructor.chapters.index')
            ->with('success', 'Chapter created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chapter $chapter)
    {
        // Verify chapter belongs to instructor's course
        if ($chapter->course->instructor_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this chapter.');
        }
        
        $chapter->load(['course', 'createdBy', 'updatedBy']);
        return view('backend.instructor.chapters.show', compact('chapter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chapter $chapter)
    {
        // Verify chapter belongs to instructor's course
        if ($chapter->course->instructor_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this chapter.');
        }
        
        $courses = Course::where('instructor_id', auth()->id())->get();
        $chapter->load(['course', 'createdBy', 'updatedBy']);
        return view('backend.instructor.chapters.edit', compact('chapter', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chapter $chapter)
    {
        // Verify chapter belongs to instructor's course
        if ($chapter->course->instructor_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this chapter.');
        }
        
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
            'is_published' => 'sometimes|boolean',
        ]);

        // Verify new course belongs to instructor
        $course = Course::where('id', $validatedData['course_id'])
                       ->where('instructor_id', auth()->id())
                       ->firstOrFail();

        // Set defaults
        $validatedData['is_published'] = $request->has('is_published');
        $validatedData['updated_by'] = auth()->id();

        $chapter->update($validatedData);

        return redirect()->route('instructor.chapters.index')
            ->with('success', 'Chapter updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chapter $chapter)
    {
        // Verify chapter belongs to instructor's course
        if ($chapter->course->instructor_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this chapter.');
        }
        
        $chapter->delete();

        return redirect()->route('instructor.chapters.index')
            ->with('success', 'Chapter deleted successfully.');
    }
}