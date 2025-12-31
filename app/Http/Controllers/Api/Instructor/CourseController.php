<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = auth()->user()->courses()->with(['category', 'enrollments']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['status', 'category_id', 'level']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['title', 'description']);
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $courses = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($courses->through(fn($course) => new CourseResource($course)));
    }

    public function show(Course $course)
    {
        $this->authorize('view', $course);
        return $this->resource(new CourseResource($course->load(['chapters.lessons', 'enrollments', 'reviews'])));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:course_categories,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1',
            'thumbnail' => 'nullable|image|max:2048',
            'preview_video' => 'nullable|file|mimes:mp4,mov,avi|max:51200',
            'tags' => 'array',
            'requirements' => 'array',
            'what_you_learn' => 'array'
        ]);

        $validated['instructor_id'] = auth()->id();
        $validated['status'] = 'draft';

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        if ($request->hasFile('preview_video')) {
            $validated['preview_video'] = $request->file('preview_video')->store('courses/previews', 'public');
        }

        $course = Course::create($validated);

        return $this->resource(new CourseResource($course), 'Course created successfully', 201);
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'short_description' => 'string|max:500',
            'category_id' => 'exists:course_categories,id',
            'level' => 'in:beginner,intermediate,advanced',
            'price' => 'numeric|min:0',
            'duration_hours' => 'integer|min:1',
            'thumbnail' => 'nullable|image|max:2048',
            'preview_video' => 'nullable|file|mimes:mp4,mov,avi|max:51200',
            'tags' => 'array',
            'requirements' => 'array',
            'what_you_learn' => 'array'
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        if ($request->hasFile('preview_video')) {
            if ($course->preview_video) {
                Storage::disk('public')->delete($course->preview_video);
            }
            $validated['preview_video'] = $request->file('preview_video')->store('courses/previews', 'public');
        }

        $course->update($validated);

        return $this->resource(new CourseResource($course), 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);
        
        if ($course->enrollments()->exists()) {
            return $this->error('Cannot delete course with active enrollments', null, 422);
        }

        // Delete associated files
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        if ($course->preview_video) {
            Storage::disk('public')->delete($course->preview_video);
        }

        $course->delete();
        return $this->success(null, 'Course deleted successfully');
    }

    public function publish(Course $course)
    {
        $this->authorize('update', $course);
        
        if (!$this->canPublishCourse($course)) {
            return $this->error('Course is not ready for publishing. Please ensure all required content is added.', null, 422);
        }

        $course->update(['status' => 'published', 'published_at' => now()]);
        
        return $this->resource(new CourseResource($course), 'Course published successfully');
    }

    public function unpublish(Course $course)
    {
        $this->authorize('update', $course);
        
        $course->update(['status' => 'draft']);
        
        return $this->resource(new CourseResource($course), 'Course unpublished successfully');
    }

    public function duplicate(Course $course)
    {
        $this->authorize('view', $course);
        
        $newCourse = $course->replicate();
        $newCourse->title = $course->title . ' (Copy)';
        $newCourse->status = 'draft';
        $newCourse->published_at = null;
        $newCourse->save();

        // Duplicate chapters and lessons
        foreach ($course->chapters as $chapter) {
            $newChapter = $chapter->replicate();
            $newChapter->course_id = $newCourse->id;
            $newChapter->save();

            foreach ($chapter->lessons as $lesson) {
                $newLesson = $lesson->replicate();
                $newLesson->chapter_id = $newChapter->id;
                $newLesson->save();
            }
        }

        return $this->resource(new CourseResource($newCourse), 'Course duplicated successfully', 201);
    }

    public function preview(Course $course)
    {
        $this->authorize('view', $course);
        
        $previewData = [
            'course' => new CourseResource($course->load(['chapters.lessons'])),
            'first_lesson' => $course->chapters()->first()?->lessons()->first(),
            'total_lessons' => $course->chapters()->withCount('lessons')->get()->sum('lessons_count')
        ];

        return $this->success($previewData, 'Course preview data retrieved successfully');
    }

    private function canPublishCourse(Course $course): bool
    {
        return $course->chapters()->exists() && 
               $course->chapters()->whereHas('lessons')->exists() &&
               !empty($course->description) &&
               !empty($course->thumbnail);
    }
}