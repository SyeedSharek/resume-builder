<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Testimonial::with(['instructor', 'student', 'course']);

        if ($request->filled('search')) {
            $query->where('student_name', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $testimonials = $query->paginate(15);
        return view('backend.admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.admin.testimonials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_position' => 'nullable|string|max:255',
            'student_company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:saas,instructor,student,course,recruiter_vendor,organization',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        try {
            Testimonial::create([
                'instructor_id' => auth()->id(),
                'student_id' => auth()->id(),
                'student_name' => $request->student_name,
                'student_email' => $request->student_email,
                'student_position' => $request->student_position,
                'student_company' => $request->student_company,
                'content' => $request->content,
                'type' => $request->type,
                'rating' => $request->rating,
                'is_featured' => $request->boolean('is_featured'),
                'is_approved' => $request->boolean('is_approved'),
                'approved_at' => $request->boolean('is_approved') ? now() : null,
                'approved_by' => $request->boolean('is_approved') ? auth()->id() : null,
            ]);

            return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create testimonial: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        return view('backend.admin.testimonials.show', compact('testimonial'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial)
    {
        return view('backend.admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_position' => 'nullable|string|max:255',
            'student_company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:saas,instructor,student,course,recruiter_vendor,organization',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $testimonial->update([
            'student_name' => $request->student_name,
            'student_email' => $request->student_email,
            'student_position' => $request->student_position,
            'student_company' => $request->student_company,
            'content' => $request->content,
            'type' => $request->type,
            'rating' => $request->rating,
            'is_featured' => $request->boolean('is_featured'),
            'is_approved' => $request->boolean('is_approved'),
            'approved_at' => $request->boolean('is_approved') ? now() : null,
            'approved_by' => $request->boolean('is_approved') ? auth()->id() : null,
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {
        try {
            $testimonial->delete();
            return response()->json(['success' => true, 'message' => 'Testimonial deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete testimonial'], 500);
        }
    }

    /**
     * Handle bulk actions.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,feature,unfeature,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:testimonials,id'
        ]);

        $testimonials = Testimonial::whereIn('id', $request->ids);

        switch ($request->action) {
            case 'approve':
                $testimonials->update([
                    'is_approved' => true,
                    'approved_at' => now(),
                    'approved_by' => auth()->id()
                ]);
                break;
            case 'reject':
                $testimonials->update([
                    'is_approved' => false,
                    'approved_at' => null,
                    'approved_by' => null
                ]);
                break;
            case 'feature':
                $testimonials->update(['is_featured' => true]);
                break;
            case 'unfeature':
                $testimonials->update(['is_featured' => false]);
                break;
            case 'delete':
                $testimonials->delete();
                break;
        }

        return response()->json(['success' => true]);
    }
}
