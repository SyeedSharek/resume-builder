<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QuizController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('backend.instructor.quizzes.index', compact('courses'));
    }

    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
            $instructorLessonIds = Lesson::whereIn('course_id', $instructorCourseIds)->pluck('id');
            
            $query = Quiz::with(['lesson.course'])
                ->whereIn('lesson_id', $instructorLessonIds);

            if ($request->filled('course')) {
                $lessonIds = Lesson::where('course_id', $request->course)->pluck('id');
                $query->whereIn('lesson_id', $lessonIds);
            }

            return DataTables::of($query)
                ->addColumn('course_title', function ($quiz) {
                    return $quiz->lesson && $quiz->lesson->course ? $quiz->lesson->course->title : 'N/A';
                })
                ->addColumn('lesson_title', function ($quiz) {
                    return $quiz->lesson ? $quiz->lesson->title : 'N/A';
                })
                ->addColumn('questions_count', function ($quiz) {
                    return $quiz->questions()->count();
                })
                ->addColumn('attempts_count', function ($quiz) {
                    return $quiz->attempts()->count();
                })
                ->addColumn('action', function ($quiz) {
                    $showUrl = route('instructor.quizzes.show', $quiz->id);
                    $editUrl = route('instructor.quizzes.edit', $quiz->id);
                    $deleteUrl = route('instructor.quizzes.destroy', $quiz->id);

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
                                        data-quiz-name="' . e($quiz->title) . '" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.quizzes.create', compact('courses', 'lessons'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $lesson = Lesson::where('id', $validatedData['lesson_id'])
                       ->whereHas('course', function($query) {
                           $query->where('instructor_id', auth()->id());
                       })
                       ->firstOrFail();

        Quiz::create($validatedData);

        return redirect()->route('instructor.quizzes.index')
            ->with('success', 'Quiz created successfully.');
    }

    public function show(Quiz $quiz)
    {
        if ($quiz->lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->load(['lesson.course', 'questions.answers', 'attempts.student']);
        return view('backend.instructor.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        if ($quiz->lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $courses = Course::where('instructor_id', auth()->id())->get();
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.quizzes.edit', compact('quiz', 'courses', 'lessons'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        if ($quiz->lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $validatedData = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $lesson = Lesson::where('id', $validatedData['lesson_id'])
                       ->whereHas('course', function($query) {
                           $query->where('instructor_id', auth()->id());
                       })
                       ->firstOrFail();

        $quiz->update($validatedData);

        return redirect()->route('instructor.quizzes.index')
            ->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Quiz $quiz)
    {
        if ($quiz->lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->delete();

        return redirect()->route('instructor.quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }
}