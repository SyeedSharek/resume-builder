<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\ResumeTemplate;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function getTemplates(Request $request)
    {
        $query = ResumeTemplate::query();

        // Apply filter if provided
        if ($request->filled('filter') && $request->filter !== 'all') {
            $query->where('name', 'like', '%' . $request->filter . '%')
                ->orWhere('description', 'like', '%' . $request->filter . '%');
        }

        // Paginate results (6 per page)
        $templates = $query->paginate(6);

        // Return JSON response with pagination info
        return response()->json([
            'data'           => $templates->items(),
            'current_page'   => $templates->currentPage(),
            'last_page'      => $templates->lastPage(),
            'per_page'       => $templates->perPage(),
            'total'          => $templates->total(),
            'has_more_pages' => $templates->hasMorePages(),
        ]);
    }

    public function preview3($id)
    {
        $resume   = Resume::findOrFail($id);
        $template = ResumeTemplate::where('id', $resume->template_id)->first();

        return view('frontend.page.template-preview', compact('template', 'resume'));
    }

    public function testPreview($id)
    {
        $resume            = Resume::find($id);
        $template          = ResumeTemplate::where('id', $resume->template_id)->first();
        $templates         = ResumeTemplate::all();
        $currentTemplateId = $template ? $template->id : 1;
        return view('frontend.customer.resume.preview', compact('template', 'resume', 'templates', 'currentTemplateId'));

    }
    // getTemplate
    public function templateWiseResumePreview($id, $templateId)
    {
        $resume            = Resume::findOrFail($id);
        $template          = ResumeTemplate::where('id', $templateId)->first();
        $templates         = ResumeTemplate::all();
        $currentTemplateId = $template ? $template->id : 1;

        if (! $template) {
            return redirect()->back()->with('error', 'Template not found.');
        }

        // Update the resume's template_id
        $resume->template_id = $templateId;
        $resume->save();

        return view('frontend.customer.resume.preview', compact('template', 'resume', 'templates', 'currentTemplateId'));
    }

    public function templatePreview($id)
    {
        $template = ResumeTemplate::find($id);
        return view('frontend.page.template-preview', compact('template'));
    }

    public function templateHtmlPreview($id)
    {
        $template = ResumeTemplate::findOrFail($id);
        $path     = resource_path('views/frontend/page/html/' . $template->id . '.blade.php');
        if (! file_exists($path)) {
            abort(404, 'Template view not found.');
        }
        return view('frontend.page.html.' . $template->id, compact('template'));
    }
}
