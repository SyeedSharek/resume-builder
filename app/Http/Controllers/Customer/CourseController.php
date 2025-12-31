<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['courseCategory', 'instructor'])
            ->where('is_published', true);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Level filter
        if ($request->filled('level') && $request->level !== 'all') {
            $query->where('level', $request->level);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('course_category_id', $request->category);
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'popular':
                $query->orderBy('enrollments', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
        }

        // AJAX request for load more
        if ($request->ajax()) {
            $page    = $request->get('page', 1);
            $courses = $query->skip(($page - 1) * 6)->take(6)->get();

            return response()->json([
                'courses'  => $courses->map(function ($course) {
                    return [
                        'id'                => $course->id,
                        'title'             => $course->title,
                        'short_description' => $course->short_description,
                        'thumbnail'         => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                        'price'             => $course->price,
                        'discount_price'    => $course->discount_price,
                        'level'             => $course->level,
                        'rating'            => $course->rating,
                        'enrollments'       => $course->enrollments,
                        'instructor_name'   => $course->instructor->name ?? 'Unknown',
                        'category_id'       => $course->course_category_id,
                        'is_enrolled'       => auth()->check() && auth()->user()->role === 'customer'
                            ? auth()->user()->courseEnrollments()->where('course_id', $course->id)->exists()
                            : false,
                    ];
                }),
                'has_more' => $query->count() > $page * 6,
            ]);
        }

        // Initial load - first 12 courses
        $courses      = $query->take(12)->get();
        $totalCourses = Course::where('is_published', true)->count();
        $categories   = CourseCategory::where('is_active', true)->whereNull('parent_id')->get();
        return view('frontend.customer.courses.index', compact('courses', 'totalCourses', 'categories'));
    }

    public function show($id)
    {
        $course = Course::with(['courseCategory', 'instructor', 'chapters.lessons'])->findOrFail($id);
        
        // Check if user is enrolled
        $isEnrolled = false;
        $enrollment = null;
        
        if (auth()->check() && auth()->user()->role_id == 2) {
            $enrollment = auth()->user()->enrollments()->where('course_id', $course->id)->first();
            $isEnrolled = $enrollment !== null;
        }
        
        // Get related courses
        $relatedCourses = Course::where('course_category_id', $course->course_category_id)
            ->where('id', '!=', $course->id)
            ->where('is_published', true)
            ->limit(4)
            ->get();
        
        // Get course reviews (if you have a reviews system)
        $reviews = collect(); // Placeholder for reviews
        
        return view('frontend.customer.courses.show', compact('course', 'isEnrolled', 'enrollment', 'relatedCourses', 'reviews'));
    }
}
