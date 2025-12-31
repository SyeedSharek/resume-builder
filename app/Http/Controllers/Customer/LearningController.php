<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Progress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LearningController extends Controller
{
    public function study($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        // Check if user is enrolled
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        if (!$enrollment) {
            return redirect()->route('customer.courses.show', $course->id)
                ->with('error', 'You need to purchase this course first.');
        }

        $course->load(['chapters.lessons', 'instructor']);

        // Get user progress
        $completedLessons = $user->progress()
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->toArray();

        // Get first incomplete lesson or first lesson
        $currentLesson = null;
        foreach ($course->chapters as $chapter) {
            foreach ($chapter->lessons as $lesson) {
                if (!in_array($lesson->id, $completedLessons)) {
                    $currentLesson = $lesson;
                    break 2;
                }
            }
        }

        if (!$currentLesson && $course->lessons->count() > 0) {
            $currentLesson = $course->lessons->first();
        }

        return view('frontend.customer.learning.study', compact('course', 'enrollment', 'completedLessons', 'currentLesson'));
    }

    public function lesson($courseId, $lessonId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);
        $lesson = Lesson::findOrFail($lessonId);

        // Check if user is enrolled
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        if (!$enrollment) {
            return redirect()->route('customer.courses.show', $course->id)
                ->with('error', 'You need to purchase this course first.');
        }

        // Check if lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $course->load(['chapters.lessons', 'instructor']);
        $lesson->load(['chapter']);

        // Get user progress
        $progress = $user->progress()
            ->where('course_id', $course->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        $completedLessons = $user->progress()
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->toArray();

        return view('frontend.customer.learning.lesson', compact('course', 'lesson', 'enrollment', 'progress', 'completedLessons'));
    }

    public function completeLesson(Request $request, $courseId, $lessonId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);
        $lesson = Lesson::findOrFail($lessonId);

        // Check if user is enrolled
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        if (!$enrollment) {
            return response()->json(['success' => false, 'message' => 'Not enrolled']);
        }

        // Check if lesson has quiz
        $quiz = $lesson->quizzes()->first();
        if ($quiz) {
            return response()->json([
                'success' => true,
                'has_quiz' => true,
                'quiz_id' => $quiz->id,
                'message' => 'Please complete the quiz to finish this lesson.'
            ]);
        }

        // Mark lesson as completed
        Progress::updateOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
        ], [
            'is_completed' => true,
            'completed_at' => now(),
            'progress_percentage' => 100,
        ]);

        // Update enrollment progress
        $this->updateEnrollmentProgress($user, $course);

        return response()->json([
            'success' => true,
            'has_quiz' => false,
            'message' => 'Lesson completed!'
        ]);
    }

    public function quiz($courseId, $lessonId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);
        $lesson = Lesson::findOrFail($lessonId);

        // Check enrollment
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        if (!$enrollment) {
            return redirect()->route('customer.courses.show', $course->id)
                ->with('error', 'You need to purchase this course first.');
        }

        // Get quiz for this lesson
        $quiz = $lesson->quizzes()->with(['questions.answers'])->first();
        if (!$quiz) {
            return redirect()->route('customer.learning.lesson', [$courseId, $lessonId])
                ->with('error', 'No quiz available for this lesson.');
        }

        // Handle retake request
        if (request()->get('retake') === '1') {
            $user->quizAttempts()->where('quiz_id', $quiz->id)->delete();
            return redirect()->route('customer.learning.quiz', [$courseId, $lessonId]);
        }

        // Check if user already attempted this quiz
        $attempt = $user->quizAttempts()->where('quiz_id', $quiz->id)->first();

        return view('frontend.customer.learning.my-courses', compact('course', 'lesson', 'quiz', 'attempt'));
    }

    public function submitQuiz(Request $request, $courseId, $lessonId)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'answers' => 'required|array',
            'answers.*' => 'required|exists:answers,id'
        ]);

        $user = Auth::user();
        $course = Course::findOrFail($courseId);
        $lesson = Lesson::findOrFail($lessonId);
        $quiz = Quiz::findOrFail($request->quiz_id);

        // Check enrollment
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        if (!$enrollment) {
            return response()->json(['success' => false, 'message' => 'Not enrolled']);
        }

        // Calculate score
        $totalQuestions = $quiz->questions()->count();
        $correctAnswers = 0;
        $userAnswers = $request->answers;

        foreach ($quiz->questions as $question) {
            $userAnswerId = $userAnswers[$question->id] ?? null;
            if ($userAnswerId) {
                $answer = $question->answers()->find($userAnswerId);
                if ($answer && $answer->is_correct) {
                    $correctAnswers++;
                }
            }
        }

        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
        $isPassed = $score >= 70; // 70% passing grade

        // Save or update quiz attempt
        $attempt = QuizAttempt::updateOrCreate([
            'quiz_id' => $quiz->id,
            'student_id' => $user->id,
        ], [
            'answers' => $userAnswers,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'started_at' => $request->started_at ?? now(),
            'completed_at' => now(),
            'time_taken' => $request->time_taken ?? 0,
            'is_passed' => $isPassed,
        ]);

        // If passed, mark lesson as completed
        if ($isPassed) {
            Progress::updateOrCreate([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
            ], [
                'is_completed' => true,
                'completed_at' => now(),
                'progress_percentage' => 100,
            ]);

            $this->updateEnrollmentProgress($user, $course);
        }

        return response()->json([
            'success' => true,
            'score' => $score,
            'correct_answers' => $correctAnswers,
            'total_questions' => $totalQuestions,
            'is_passed' => $isPassed,
            'message' => $isPassed ? 'Congratulations! You passed the quiz.' : 'You need 70% to pass. Please try again.'
        ]);
    }

    private function updateEnrollmentProgress($user, $course)
    {
        $totalLessons = $course->lessons()->count();
        $completedLessons = $user->progress()
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->count();

        $progressPercentage = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0;

        $user->enrollments()->where('course_id', $course->id)->update([
            'progress_percentage' => $progressPercentage,
            'completed_at' => $progressPercentage >= 100 ? now() : null,
            'status' => $progressPercentage >= 100 ? 'completed' : 'active',
        ]);
    }

    public function myCourses(Request $request)
    {
        $user = Auth::user();

        // Get filter parameters
        $status = $request->get('status');
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');

        // Build query with relationships
        $query = $user->enrollments()
            ->with(['course.instructor', 'course.courseCategory', 'course.lessons']);

        // Apply filters
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('course', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('enrolled_at', 'asc');
                break;
            case 'progress':
                $query->orderBy('progress_percentage', 'desc');
                break;
            case 'title':
                $query->join('courses', 'enrollments.course_id', '=', 'courses.id')
                      ->orderBy('courses.title', 'asc')
                      ->select('enrollments.*');
                break;
            default:
                $query->orderBy('enrolled_at', 'desc');
        }

        // Handle export request
        if ($request->get('export') === 'true') {
            $allEnrollments = $query->get();
            $exportData = $allEnrollments->map(function($enrollment) {
                return [
                    'course_title' => $enrollment->course->title ?? 'N/A',
                    'instructor' => $enrollment->course->instructor->name ?? 'Unknown',
                    'status' => ucfirst($enrollment->status),
                    'progress' => $enrollment->progress_percentage . '%',
                    'enrolled_date' => $enrollment->enrolled_at ? $enrollment->enrolled_at->format('Y-m-d') : $enrollment->created_at->format('Y-m-d'),
                    'completed_date' => $enrollment->completed_at ? $enrollment->completed_at->format('Y-m-d') : 'N/A',
                    'lessons_count' => $enrollment->course->lessons->count()
                ];
            });

            return response()->json([
                'courses' => $exportData,
                'filename' => 'my_courses_' . date('Y-m-d') . '.json'
            ]);
        }

        $enrollments = $query->paginate(12);

        // Get statistics
        $totalEnrollments = $user->enrollments()->count();
        $activeEnrollments = $user->enrollments()->where('status', 'active')->count();
        $completedEnrollments = $user->enrollments()->where('status', 'completed')->count();
        $avgProgress = $user->enrollments()->avg('progress_percentage') ?? 0;

        return view('frontend.customer.learning.my-courses', compact(
            'enrollments',
            'totalEnrollments',
            'activeEnrollments',
            'completedEnrollments',
            'avgProgress'
        ));
    }
}
