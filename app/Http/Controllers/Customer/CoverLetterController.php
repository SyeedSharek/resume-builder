<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CoverLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CoverLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = CoverLetter::where('user_id', Auth::id());

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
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
            default:
                $query->orderBy('created_at', 'desc');
        }

        $coverLetters = $query->paginate(12);

        return view('frontend.customer.cover-letters.index', compact('coverLetters'));
    }

    public function create()
    {
        return view('frontend.customer.cover-letters.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $coverLetter = CoverLetter::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'company_name' => $request->company_name,
            'position' => $request->position,
            'content' => $request->content,
            'status' => 'draft',
            'template_id' => 1,
            'is_active' => true,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cover letter created successfully!',
                'cover_letter' => $coverLetter
            ]);
        }

        return redirect()->route('customer.cover-letters.index')
            ->with('success', 'Cover letter created successfully!');
    }

    public function show($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (request()->expectsJson()) {
            // Count how many job applications used this cover letter
            $applicationsCount = \App\Models\JobApplication::where('cover_letter_id', $id)->count();

            return response()->json([
                'success' => true,
                'cover_letter' => $coverLetter,
                'applications_count' => $applicationsCount
            ]);
        }

        return view('frontend.customer.cover-letters.show', compact('coverLetter'));
    }

    public function edit($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('frontend.customer.cover-letters.edit', compact('coverLetter'));
    }

    public function update(Request $request, $id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'nullable|in:draft,sent,archived'
        ]);

        $coverLetter->update([
            'title' => $request->title,
            'company_name' => $request->company_name,
            'position' => $request->position,
            'content' => $request->content,
            'status' => $request->status ?? 'draft'
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cover letter updated successfully!',
                'cover_letter' => $coverLetter
            ]);
        }

        return redirect()->route('customer.cover-letters.index')
            ->with('success', 'Cover letter updated successfully!');
    }

    public function destroy($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $coverLetter->delete();

        return response()->json(['success' => true, 'message' => 'Cover letter deleted successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:draft,sent,archived'
        ]);

        $coverLetter->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    }

    public function download($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $format = request('format', 'pdf');
        $filename = str_replace([' ', '/'], ['_', '_'], $coverLetter->title) . '_' . date('Y-m-d');

        if ($format === 'word') {
            $filename .= '.doc';
            $contentType = 'application/msword';
            
            $content = "<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>{$coverLetter->title}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .meta { background: #f5f5f5; padding: 15px; margin: 20px 0; border-left: 4px solid #007cba; }
        .content { margin-top: 30px; text-align: justify; }
    </style>
</head>
<body>
    <h1>{$coverLetter->title}</h1>
    <div class='meta'>
        <p><strong>Company:</strong> {$coverLetter->company_name}</p>
        <p><strong>Position:</strong> {$coverLetter->position}</p>
        <p><strong>Status:</strong> " . ucfirst($coverLetter->status) . "</p>
        <p><strong>Created:</strong> " . $coverLetter->created_at->format('F j, Y') . "</p>
    </div>
    <div class='content'>" . nl2br(e($coverLetter->content)) . "</div>
</body>
</html>";
            
            return response($content, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        } else {
            // PDF format - create HTML content for PDF
            $filename .= '.pdf';
            $contentType = 'application/pdf';
            
            $html = "<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>{$coverLetter->title}</title>
    <style>
        @page { margin: 1in; }
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.6; color: #333; }
        h1 { font-size: 18pt; color: #000; text-align: center; margin-bottom: 20pt; }
        .header { text-align: center; margin-bottom: 30pt; border-bottom: 1pt solid #ccc; padding-bottom: 15pt; }
        .meta { margin-bottom: 20pt; }
        .meta p { margin: 5pt 0; }
        .content { text-align: justify; margin-top: 20pt; }
        .footer { margin-top: 30pt; text-align: center; font-size: 10pt; color: #666; }
    </style>
</head>
<body>
    <div class='header'>
        <h1>{$coverLetter->title}</h1>
    </div>
    <div class='meta'>
        <p><strong>Company:</strong> {$coverLetter->company_name}</p>
        <p><strong>Position:</strong> {$coverLetter->position}</p>
        <p><strong>Date:</strong> " . $coverLetter->created_at->format('F j, Y') . "</p>
    </div>
    <div class='content'>" . nl2br(e($coverLetter->content)) . "</div>
    <div class='footer'>
        <p>Generated on " . date('F j, Y \\a\\t g:i A') . "</p>
    </div>
</body>
</html>";
            
            // For now, return HTML as PDF (you can integrate a proper PDF library later)
            return response($html, 200, [
                'Content-Type' => 'text/html',
                'Content-Disposition' => 'attachment; filename="' . str_replace('.pdf', '.html', $filename) . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }
    }

    public function duplicate($id)
    {
        \Log::info('Duplicate method called', ['id' => $id, 'user_id' => Auth::id()]);
        
        try {
            $coverLetter = CoverLetter::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $duplicate = $coverLetter->replicate();
            $duplicate->title = $coverLetter->title . ' (Copy)';
            $duplicate->created_at = now();
            $duplicate->updated_at = now();
            $duplicate->save();

            return response()->json([
                'success' => true, 
                'message' => 'Cover letter duplicated successfully',
                'duplicate_id' => $duplicate->id
            ]);
        } catch (\Exception $e) {
            \Log::error('Duplicate error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false, 
                'message' => 'Failed to duplicate cover letter: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export()
    {
        $coverLetters = CoverLetter::where('user_id', Auth::id())->get();

        $filename = 'cover_letters_' . date('Y-m-d') . '.zip';

        return response()->streamDownload(function() use ($coverLetters) {
            // Create ZIP with all cover letters
            echo 'Export functionality - ZIP file with all cover letters';
        }, $filename, ['Content-Type' => 'application/zip']);
    }

    public function apiIndex()
    {
        $coverLetters = CoverLetter::where('user_id', Auth::id())
            ->select('id', 'title', 'company_name', 'position', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($coverLetters);
    }

    public function publicShare($id)
    {
        $coverLetter = CoverLetter::findOrFail($id);

        return view('frontend.cover-letter.public-share', compact('coverLetter'));
    }

  

    public function preview($id, $templateId = null)
    {
        try {
            Log::info('Cover letter preview requested', [
                'id' => $id,
                'templateId' => $templateId,
                'user_id' => Auth::id(),
                'request_method' => request()->method(),
                'is_ajax' => request()->ajax(),
                'expects_json' => request()->expectsJson()
            ]);

            // Validate ID is numeric
            if (!is_numeric($id)) {
                throw new \InvalidArgumentException('Invalid cover letter ID');
            }

            $coverLetter = CoverLetter::where('id', $id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$coverLetter) {
                Log::warning('Cover letter not found', [
                    'id' => $id,
                    'user_id' => Auth::id(),
                    'total_user_cover_letters' => CoverLetter::where('user_id', Auth::id())->count()
                ]);

                // For AJAX requests, return JSON error
                if (request()->ajax() || request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cover letter not found or you do not have permission to view it.',
                        'debug' => [
                            'id' => $id,
                            'user_id' => Auth::id(),
                            'user_cover_letters' => CoverLetter::where('user_id', Auth::id())->pluck('id')->toArray()
                        ]
                    ], 404);
                }

                // For regular requests, show error view
                return view('frontend.customer.cover-letters.preview', [
                    'coverLetter' => null,
                    'template' => null,
                    'error' => 'Cover letter not found or you do not have permission to view it.'
                ]);
            }

            $template = null;
            if ($templateId) {
                $template = \App\Models\CoverLetterTemplate::where('id', $templateId)
                    ->where('is_active', true)
                    ->first();
                Log::info('Template loaded', ['template_id' => $templateId, 'found' => $template ? true : false]);
            }

            Log::info('Cover letter preview successful', ['cover_letter_id' => $coverLetter->id]);
            return view('frontend.customer.cover-letters.preview', compact('coverLetter', 'template'));

        } catch (\Exception $e) {
            Log::error('Cover letter preview error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'id' => $id,
                'user_id' => Auth::id()
            ]);

            // For AJAX requests, return JSON error
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to load cover letter preview: ' . $e->getMessage(),
                    'debug' => [
                        'error' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]
                ], 500);
            }

            // For regular requests, show error view
            return view('frontend.customer.cover-letters.preview', [
                'coverLetter' => null,
                'template' => null,
                'error' => 'Failed to load cover letter preview. Please try again.'
            ]);
        }
    }
}
