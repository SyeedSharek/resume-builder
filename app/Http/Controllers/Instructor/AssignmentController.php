<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AssignmentController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.assignments.index', compact('courses'));
    }

    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
            
            $query = Assignment::with(['course', 'lesson', 'creator'])
                ->whereIn('course_id', $instructorCourseIds);

            if ($request->filled('course')) {
                $query->where('course_id', $request->course);
            }
            
            if ($request->filled('status')) {
                $query->where('is_published', $request->status);
            }

            return DataTables::of($query)
                ->addColumn('course_title', function ($assignment) {
                    return $assignment->course ? $assignment->course->title : 'N/A';
                })
                ->addColumn('lesson_title', function ($assignment) {
                    return $assignment->lesson ? $assignment->lesson->title : 'Course Level';
                })
                ->editColumn('due_date', function ($assignment) {
                    return $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No Due Date';
                })
                ->editColumn('is_published', function ($assignment) {
                    return $assignment->is_published ? 
                        '<span class="badge bg-success">Published</span>' : 
                        '<span class="badge bg-secondary">Draft</span>';
                })
                ->addColumn('submissions_count', function ($assignment) {
                    return $assignment->submissions()->count();
                })
                ->addColumn('action', function ($assignment) {
                    $showUrl = route('instructor.assignments.show', $assignment->id);
                    $editUrl = route('instructor.assignments.edit', $assignment->id);
                    $deleteUrl = route('instructor.assignments.destroy', $assignment->id);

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
                                        data-assignment-name="' . e($assignment->title) . '" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['is_published', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.assignments.create', compact('courses', 'lessons'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructions' => 'nullable|string',
            'max_score' => 'required|integer|min:1|max:1000',
            'due_date' => 'nullable|date|after:today',
        ]);

        $course = Course::where('id', $validatedData['course_id'])
                       ->where('instructor_id', auth()->id())
                       ->firstOrFail();

        $validatedData['is_published'] = $request->boolean('is_published');
        $validatedData['created_by'] = auth()->id();

        Assignment::create($validatedData);

        return redirect()->route('instructor.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment)
    {
        if ($assignment->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $assignment->load(['course', 'lesson', 'creator', 'submissions.student']);
        return view('backend.instructor.assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        if ($assignment->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $courses = Course::where('instructor_id', auth()->id())->get();
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.assignments.edit', compact('assignment', 'courses', 'lessons'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        if ($assignment->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructions' => 'nullable|string',
            'max_score' => 'required|integer|min:1|max:1000',
            'due_date' => 'nullable|date',
        ]);

        $course = Course::where('id', $validatedData['course_id'])
                       ->where('instructor_id', auth()->id())
                       ->firstOrFail();

        $validatedData['is_published'] = $request->boolean('is_published');

        $assignment->update($validatedData);

        return redirect()->route('instructor.assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $assignment->delete();

        return redirect()->route('instructor.assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }
}