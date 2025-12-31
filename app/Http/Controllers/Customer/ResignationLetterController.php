<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ResignationLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResignationLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = ResignationLetter::where('user_id', Auth::id());

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('company_name', 'like', '%' . $request->search . '%')
                    ->orWhere('position', 'like', '%' . $request->search . '%')
                    ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'resignation_date':
                $query->orderBy('resignation_date', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $resignationLetters = $query->paginate(12);

        return view('frontend.customer.resignation-letters.index', compact('resignationLetters'));
    }

    public function create()
    {
        return view('frontend.customer.resignation-letters.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'company_name' => 'required|string|max:255',
                'position' => 'nullable|string|max:255',
                'manager_name' => 'nullable|string|max:255',
                'resignation_date' => 'nullable|date',
                'last_working_day' => 'nullable|date',
                'reason' => 'nullable|string|max:500',
                'content' => 'required|string',
                'status' => 'nullable|in:draft,submitted,approved,rejected'
            ]);

            $resignationLetter = ResignationLetter::create([
                'user_id' => Auth::id(),
                'title' => $request->title,
                'company_name' => $request->company_name,
                'position' => $request->position,
                'manager_name' => $request->manager_name,
                'resignation_date' => $request->resignation_date,
                'last_working_day' => $request->last_working_day,
                'reason' => $request->reason,
                'content' => $request->content,
                'status' => $request->status ?? 'draft',
                'template_id' => 1,
                'is_active' => true,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Resignation letter created successfully!',
                    'resignation_letter' => $resignationLetter
                ]);
            }

            return redirect()->route('customer.resignation-letters.index')
                ->with('success', 'Resignation letter created successfully!');
        } catch (\Exception $e) {
            \Log::error('Resignation letter creation error: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating resignation letter: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'resignation_letter' => $resignationLetter
            ]);
        }

        return view('frontend.customer.resignation-letters.show', compact('resignationLetter'));
    }

    public function edit($id)
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('frontend.customer.resignation-letters.edit', compact('resignationLetter'));
    }



    public function update(Request $request, $id)
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'manager_name' => 'nullable|string|max:255',
            'resignation_date' => 'nullable|date',
            'last_working_day' => 'nullable|date|after_or_equal:resignation_date',
            'reason' => 'nullable|string|max:500',
            'content' => 'required|string',
            'status' => 'nullable|in:draft,submitted,approved,rejected'
        ]);

        $resignationLetter->update([
            'title' => $request->title,
            'company_name' => $request->company_name,
            'position' => $request->position,
            'manager_name' => $request->manager_name,
            'resignation_date' => $request->resignation_date,
            'last_working_day' => $request->last_working_day,
            'reason' => $request->reason,
            'content' => $request->content,
            'status' => $request->status ?? 'draft'
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Resignation letter updated successfully!',
            'resignation_letter' => $resignationLetter
        ], 200);
    }

    public function destroy($id)
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $resignationLetter->delete();

        return response()->json(['success' => true, 'message' => 'Resignation letter deleted successfully']);
    }

    public function download($id, $format = 'pdf')
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $filename = str_replace(' ', '_', $resignationLetter->title) . '.' . $format;

        return response()->streamDownload(function () use ($resignationLetter) {
            echo $resignationLetter->content;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function duplicate($id)
    {
        $resignationLetter = ResignationLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $duplicate = $resignationLetter->replicate();
        $duplicate->title = $resignationLetter->title . ' (Copy)';
        $duplicate->save();

        return response()->json(['success' => true, 'message' => 'Resignation letter duplicated successfully']);
    }

    public function export()
    {
        $resignationLetters = ResignationLetter::where('user_id', Auth::id())->get();

        $filename = 'resignation_letters_' . date('Y-m-d') . '.zip';

        return response()->streamDownload(function () use ($resignationLetters) {
            echo 'Export functionality - ZIP file with all resignation letters';
        }, $filename, ['Content-Type' => 'application/zip']);
    }
}
