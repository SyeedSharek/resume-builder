<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Course;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class InstructorLessonController extends Controller
{
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        $chapters = Chapter::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.lessons.index', compact('courses', 'chapters'));
    }

    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
            
            $query = Lesson::with(['course', 'chapter'])
                ->whereIn('course_id', $instructorCourseIds);

            if ($request->filled('course')) {
                $query->where('course_id', $request->course);
            }
            
            if ($request->filled('chapter')) {
                $query->where('chapter_id', $request->chapter);
            }
            
            if ($request->filled('status')) {
                $query->where('is_published', $request->status);
            }

            return DataTables::of($query)
                ->addColumn('course_title', function ($lesson) {
                    return $lesson->course ? $lesson->course->title : 'No Course';
                })
                ->addColumn('chapter_title', function ($lesson) {
                    return $lesson->chapter ? $lesson->chapter->title : 'No Chapter';
                })
                ->editColumn('is_published', function ($lesson) {
                    return $lesson->is_published ? 
                        '<span class="badge bg-success">Published</span>' : 
                        '<span class="badge bg-secondary">Draft</span>';
                })
                ->editColumn('is_free', function ($lesson) {
                    return $lesson->is_free ? 
                        '<span class="badge bg-info">Free</span>' : 
                        '<span class="badge bg-warning">Premium</span>';
                })
                ->editColumn('video_duration', function ($lesson) {
                    return $lesson->video_duration ?: 'N/A';
                })
                ->editColumn('created_at', function ($lesson) {
                    return $lesson->created_at->format('M d, Y');
                })
                ->addColumn('action', function ($lesson) {
                    $showUrl = route('instructor.lessons.show', $lesson->id);
                    $editUrl = route('instructor.lessons.edit', $lesson->id);
                    $deleteUrl = route('instructor.lessons.destroy', $lesson->id);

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
                                        data-lesson-name="' . e($lesson->title) . '" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['is_published', 'is_free', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        $chapters = Chapter::whereIn('course_id', $courses->pluck('id'))->get();
        return view('backend.instructor.lessons.create', compact('courses', 'chapters'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'course_id' => 'required|exists:courses,id',
                'chapter_id' => 'nullable|exists:chapters,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'content' => 'nullable|string',
                'video_url' => 'nullable|url',
                'video_duration' => 'nullable|string|max:20',
                'order' => 'nullable|integer|min:0',
                'attachments.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,zip,txt,jpg,jpeg,png',
            ]);
            
            // Convert empty strings to null
            if (empty($validatedData['chapter_id'])) {
                $validatedData['chapter_id'] = null;
            }

            // Verify course belongs to instructor
            $course = Course::where('id', $validatedData['course_id'])
                           ->where('instructor_id', auth()->id())
                           ->first();
            
            if (!$course) {
                return back()->withErrors(['course_id' => 'Invalid course selected.'])->withInput();
            }

            // Verify chapter belongs to course if provided
            if (!empty($validatedData['chapter_id'])) {
                $chapter = Chapter::where('id', $validatedData['chapter_id'])
                                 ->where('course_id', $validatedData['course_id'])
                                 ->first();
                if (!$chapter) {
                    return back()->withErrors(['chapter_id' => 'Selected chapter does not belong to the selected course.'])->withInput();
                }
            }

            $validatedData['user_id'] = auth()->id();
            $validatedData['is_published'] = $request->boolean('is_published');
            $validatedData['is_free'] = $request->boolean('is_free');
            $validatedData['created_by'] = auth()->id();
            $validatedData['updated_by'] = auth()->id();
            
            if (!isset($validatedData['order'])) {
                $validatedData['order'] = Lesson::where('course_id', $validatedData['course_id'])->max('order') + 1;
            }

            // Handle file uploads
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('lessons/attachments', 'public');
                        $attachments[] = [
                            'name' => $file->getClientOriginalName(),
                            'path' => $path,
                            'size' => $file->getSize(),
                            'type' => $file->getClientMimeType()
                        ];
                    }
                }
            }
            $validatedData['attachments'] = !empty($attachments) ? $attachments : null;

            Lesson::create($validatedData);

            return redirect()->route('instructor.lessons.index')
                ->with('success', 'Lesson created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create lesson: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Lesson $lesson)
    {
        if ($lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $lesson->load(['course', 'chapter', 'createdBy', 'updatedBy']);
        return view('backend.instructor.lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        if ($lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $courses = Course::where('instructor_id', auth()->id())->get();
        $chapters = Chapter::whereIn('course_id', $courses->pluck('id'))->get();
        $lesson->load(['course', 'chapter']);
        return view('backend.instructor.lessons.edit', compact('lesson', 'courses', 'chapters'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        if ($lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        try {
            $validatedData = $request->validate([
                'course_id' => 'required|exists:courses,id',
                'chapter_id' => 'nullable|exists:chapters,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'content' => 'nullable|string',
                'video_url' => 'nullable|url',
                'video_duration' => 'nullable|string|max:20',
                'order' => 'nullable|integer|min:0',
                'attachments.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,zip,txt,jpg,jpeg,png',
            ]);
            
            // Convert empty strings to null
            if (empty($validatedData['chapter_id'])) {
                $validatedData['chapter_id'] = null;
            }

            // Verify new course belongs to instructor
            $course = Course::where('id', $validatedData['course_id'])
                           ->where('instructor_id', auth()->id())
                           ->first();
            
            if (!$course) {
                return back()->withErrors(['course_id' => 'Invalid course selected.'])->withInput();
            }

            // Verify chapter belongs to course if provided
            if (!empty($validatedData['chapter_id'])) {
                $chapter = Chapter::where('id', $validatedData['chapter_id'])
                                 ->where('course_id', $validatedData['course_id'])
                                 ->first();
                if (!$chapter) {
                    return back()->withErrors(['chapter_id' => 'Selected chapter does not belong to the selected course.'])->withInput();
                }
            }

            $validatedData['is_published'] = $request->boolean('is_published');
            $validatedData['is_free'] = $request->boolean('is_free');
            $validatedData['updated_by'] = auth()->id();

            // Handle file uploads
            if ($request->hasFile('attachments')) {
                $attachments = $lesson->attachments ?? [];
                foreach ($request->file('attachments') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('lessons/attachments', 'public');
                        $attachments[] = [
                            'name' => $file->getClientOriginalName(),
                            'path' => $path,
                            'size' => $file->getSize(),
                            'type' => $file->getClientMimeType()
                        ];
                    }
                }
                $validatedData['attachments'] = !empty($attachments) ? $attachments : null;
            }

            $lesson->update($validatedData);

            return redirect()->route('instructor.lessons.index')
                ->with('success', 'Lesson updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update lesson: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Lesson $lesson)
    {
        if ($lesson->course->instructor_id !== auth()->id()) {
            abort(403);
        }
        
        $lesson->delete();

        return redirect()->route('instructor.lessons.index')
            ->with('success', 'Lesson deleted successfully.');
    }
}
