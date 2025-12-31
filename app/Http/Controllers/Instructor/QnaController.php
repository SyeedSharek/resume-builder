<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\DiscussionForum;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class QnaController extends Controller
{
    public function index()
    {
        return view('backend.instructor.qna.index');
    }

    public function debug()
    {
        $instructorId = auth()->id();
        $courses = Course::where('instructor_id', $instructorId)->get();
        $allDiscussions = DiscussionForum::with(['user', 'course'])->get();
        $instructorDiscussions = DiscussionForum::with(['user', 'course'])
            ->whereIn('course_id', $courses->pluck('id'))
            ->get();
            
        return response()->json([
            'instructor_id' => $instructorId,
            'instructor_courses_count' => $courses->count(),
            'instructor_courses' => $courses->pluck('title', 'id'),
            'total_discussions' => $allDiscussions->count(),
            'instructor_discussions_count' => $instructorDiscussions->count(),
            'instructor_discussions' => $instructorDiscussions->map(function($d) {
                return [
                    'id' => $d->id,
                    'title' => $d->title,
                    'user' => $d->user ? $d->user->name : 'No User',
                    'course' => $d->course ? $d->course->title : 'No Course',
                    'is_resolved' => $d->is_resolved,
                    'parent_id' => $d->parent_id,
                    'created_at' => $d->created_at
                ];
            })
        ]);
    }

    public function data(Request $request)
    {
        try {
            $instructorCourseIds = Course::where('instructor_id', auth()->id())->pluck('id');
            
            if ($instructorCourseIds->isEmpty()) {
                return DataTables::of(collect([]))->make(true);
            }
            
            $discussions = DiscussionForum::with(['user', 'course', 'lesson'])
                ->whereIn('course_id', $instructorCourseIds)
                ->whereNull('parent_id')
                ->select('discussion_forums.*');

            return DataTables::of($discussions)
            ->addIndexColumn()
            ->addColumn('student_name', function ($discussion) {
                return $discussion->user->name ?? 'N/A';
            })
            ->addColumn('course_title', function ($discussion) {
                return $discussion->course->title ?? 'N/A';
            })
            ->addColumn('lesson_title', function ($discussion) {
                return $discussion->lesson->title ?? 'General';
            })
            ->addColumn('replies_count', function ($discussion) {
                return $discussion->replies()->count();
            })
            ->addColumn('status', function ($discussion) {
                if ($discussion->is_resolved) {
                    return '<span class="badge bg-success">Resolved</span>';
                } elseif ($discussion->is_pinned) {
                    return '<span class="badge bg-warning">Pinned</span>';
                } else {
                    return '<span class="badge bg-primary">Open</span>';
                }
            })
            ->addColumn('created_date', function ($discussion) {
                return $discussion->created_at->format('M d, Y');
            })
            ->addColumn('action', function ($discussion) {
                $actions = '<div class="btn-group" role="group">';
                $actions .= '<a href="' . route('instructor.qna.show', $discussion->id) . '" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>';
                if (!$discussion->is_resolved) {
                    $actions .= '<button type="button" class="btn btn-sm btn-outline-success" onclick="markResolved(' . $discussion->id . ')" title="Mark Resolved"><i class="bi bi-check"></i></button>';
                }
                $actions .= '<button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteDiscussion(' . $discussion->id . ')" title="Delete"><i class="bi bi-trash"></i></button>';
                $actions .= '</div>';
                return $actions;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
        } catch (\Exception $e) {
            \Log::error('QnaController data error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(DiscussionForum $qna)
    {
        if ($qna->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $qna->increment('views');
        $qna->load(['user', 'course', 'lesson', 'replies.user']);
        
        return view('backend.instructor.qna.show', compact('qna'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'discussion_id' => 'required|exists:discussion_forums,id',
            'content' => 'required|string'
        ]);

        $discussion = DiscussionForum::findOrFail($request->discussion_id);
        
        if ($discussion->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        DiscussionForum::create([
            'course_id' => $discussion->course_id,
            'lesson_id' => $discussion->lesson_id,
            'user_id' => auth()->id(),
            'title' => 'Reply',
            'content' => $request->content,
            'parent_id' => $discussion->id
        ]);

        return redirect()->route('instructor.qna.show', $discussion->id)
            ->with('success', 'Reply posted successfully!');
    }

    public function update(Request $request, DiscussionForum $qna)
    {
        if ($qna->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $qna->update([
            'is_resolved' => $request->has('resolve')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Discussion updated successfully!'
        ]);
    }

    public function destroy(DiscussionForum $qna)
    {
        if ($qna->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $qna->delete();

        return response()->json([
            'success' => true,
            'message' => 'Discussion deleted successfully!'
        ]);
    }
}
