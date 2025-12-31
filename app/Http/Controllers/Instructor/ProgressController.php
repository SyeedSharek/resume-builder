<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Progress;
use App\Models\Course;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProgressController extends Controller
{
    public function index()
    {
        return view('backend.instructor.progress.index');
    }

    public function data(Request $request)
    {
        $progress = Progress::with(['user', 'course', 'lesson'])
            ->whereHas('course', function($query) {
                $query->where('instructor_id', auth()->id());
            })
            ->select('progress.*');

        return DataTables::of($progress)
            ->addIndexColumn()
            ->addColumn('student_name', function ($progress) {
                return $progress->user->name ?? 'N/A';
            })
            ->addColumn('course_title', function ($progress) {
                return $progress->course->title ?? 'N/A';
            })
            ->addColumn('lesson_title', function ($progress) {
                return $progress->lesson->title ?? 'N/A';
            })
            ->addColumn('status', function ($progress) {
                return $progress->progress_badge;
            })
            ->addColumn('completed_date', function ($progress) {
                return $progress->completed ? $progress->updated_at->format('M d, Y') : 'Not completed';
            })
            ->addColumn('action', function ($progress) {
                return '<a href="' . route('instructor.progress.show', $progress->id) . '" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function show(Progress $progress)
    {
        if ($progress->course->instructor_id !== auth()->id()) {
            abort(403);
        }

        return view('backend.instructor.progress.show', compact('progress'));
    }
}
