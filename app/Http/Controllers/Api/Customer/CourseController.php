<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'category', 'reviews'])
                      ->where('status', 'published');
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['category_id', 'level', 'price_min', 'price_max', 'rating']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['title', 'description', 'tags']);
        $query = $this->applyCourseFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $courses = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($courses->through(fn($course) => new CourseResource($course)));
    }

    public function show(Course $course)
    {
        if ($course->status !== 'published') {
            return $this->notFound('Course not available');
        }

        $course->increment('views_count');
        
        return $this->resource(new CourseResource($course->load([
            'instructor', 
            'category', 
            'chapters.lessons', 
            'reviews.user'
        ])));
    }

    public function preview(Course $course)
    {
        if ($course->status !== 'published') {
            return $this->notFound('Course not available');
        }

        $previewData = [
            'course' => new CourseResource($course->load(['instructor', 'category'])),
            'first_chapter' => $course->chapters()->with('lessons')->first(),
            'preview_lessons' => $course->chapters()
                                      ->with(['lessons' => function($query) {
                                          $query->where('is_preview', true)->limit(3);
                                      }])
                                      ->get()
                                      ->pluck('lessons')
                                      ->flatten(),
            'instructor_courses' => $this->getInstructorOtherCourses($course),
            'similar_courses' => $this->getSimilarCourses($course)
        ];

        return $this->success($previewData, 'Course preview data retrieved successfully');
    }

    public function enroll(Request $request, Course $course)
    {
        if ($course->status !== 'published') {
            return $this->error('Course is not available for enrollment', null, 422);
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', auth()->id())
                                       ->where('course_id', $course->id)
                                       ->first();

        if ($existingEnrollment) {
            return $this->error('You are already enrolled in this course', null, 422);
        }

        // Check if course is free or user has valid subscription
        if ($course->price > 0) {
            $user = auth()->user();
            if (!$user->hasActiveSubscription() && !$user->hasPurchasedCourse($course->id)) {
                return $this->error('Payment required to enroll in this course', null, 402);
            }
        }

        $enrollment = Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'status' => 'active'
        ]);

        // Create order record if course is paid
        if ($course->price > 0) {
            \App\Models\Order::create([
                'user_id' => auth()->id(),
                'course_id' => $course->id,
                'amount' => $course->price,
                'instructor_amount' => $course->price * 0.7, // 70% to instructor
                'platform_amount' => $course->price * 0.3,   // 30% to platform
                'status' => 'completed',
                'type' => 'course_purchase'
            ]);
        }

        // Send notification to instructor
        $course->instructor->notify(new \App\Notifications\NewEnrollment($enrollment));

        return $this->success([
            'enrollment_id' => $enrollment->id,
            'message' => 'Successfully enrolled in course'
        ], 'Course enrollment successful', 201);
    }

    private function applyCourseFilters($query, $filters)
    {
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['level'])) {
            $query->where('level', $filters['level']);
        }

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (isset($filters['rating'])) {
            $query->where('rating', '>=', $filters['rating']);
        }

        return $query;
    }

    private function getInstructorOtherCourses(Course $course)
    {
        return Course::where('instructor_id', $course->instructor_id)
                    ->where('id', '!=', $course->id)
                    ->where('status', 'published')
                    ->limit(4)
                    ->get();
    }

    private function getSimilarCourses(Course $course)
    {
        return Course::where('id', '!=', $course->id)
                    ->where('status', 'published')
                    ->where(function($query) use ($course) {
                        $query->where('category_id', $course->category_id)
                              ->orWhere('level', $course->level);
                    })
                    ->limit(6)
                    ->get();
    }
}