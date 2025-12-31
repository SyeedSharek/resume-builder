<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResumeTemplate;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResumeTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = ResumeTemplate::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status !== null) {
            $query->where('is_active', $request->status);
        }

        if ($request->type !== null) {
            $query->where('is_premium', $request->type);
        }

        $templates = $query->latest()->paginate(12);
        $categories = Category::where('type', 'resume')->get();

        return view('backend.admin.resume-templates.index', compact('templates', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('type', 'resume')->get();
        return view('backend.admin.resume-templates.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:resume_templates',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|file|mimes:html,zip|max:10240',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_premium'] = $request->has('is_premium');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('resume-templates/thumbnails', 'public');
        }

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('resume-templates/files', 'public');
        }

        ResumeTemplate::create($data);

        return redirect()->route('admin.resumes.template.index')
            ->with('success', 'Resume template created successfully.');
    }

    public function show(ResumeTemplate $template)
    {
        $template->load('category');
        return view('backend.admin.resume-templates.show', compact('template'));
    }

    public function edit(ResumeTemplate $template)
    {
        $categories = Category::where('type', 'resume')->get();
        return view('backend.admin.resume-templates.edit', compact('template', 'categories'));
    }

    public function update(Request $request, ResumeTemplate $template)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:resume_templates,name,' . $template->id,
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|file|mimes:html,zip|max:10240',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_premium'] = $request->has('is_premium');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('thumbnail')) {
            if ($template->thumbnail) {
                Storage::disk('public')->delete($template->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('resume-templates/thumbnails', 'public');
        }

        if ($request->hasFile('file_path')) {
            if ($template->file_path) {
                Storage::disk('public')->delete($template->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('resume-templates/files', 'public');
        }

        $template->update($data);

        return redirect()->route('admin.resumes.template.index')
            ->with('success', 'Resume template updated successfully.');
    }

    public function destroy(ResumeTemplate $template)
    {
        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }
        if ($template->file_path) {
            Storage::disk('public')->delete($template->file_path);
        }

        $template->delete();

        return redirect()->route('admin.resumes.template.index')
            ->with('success', 'Resume template deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $ids = $request->ids;

        if (!$ids) {
            return response()->json(['success' => false, 'message' => 'No items selected']);
        }

        switch ($action) {
            case 'activate':
                ResumeTemplate::whereIn('id', $ids)->update(['is_active' => true]);
                return response()->json(['success' => true, 'message' => 'Templates activated successfully']);

            case 'deactivate':
                ResumeTemplate::whereIn('id', $ids)->update(['is_active' => false]);
                return response()->json(['success' => true, 'message' => 'Templates deactivated successfully']);

            case 'delete':
                $templates = ResumeTemplate::whereIn('id', $ids)->get();
                foreach ($templates as $template) {
                    if ($template->thumbnail) {
                        Storage::disk('public')->delete($template->thumbnail);
                    }
                    if ($template->file_path) {
                        Storage::disk('public')->delete($template->file_path);
                    }
                    $template->delete();
                }
                return response()->json(['success' => true, 'message' => 'Templates deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

public function previewHtml(ResumeTemplate $template)
{
    $viewPath = 'frontend.page.html.' . $template->id;

    // Render the template view if it exists
    if (view()->exists($viewPath)) {
        return view($viewPath);
    }

    // Abort with 404 if the view is missing
    abort(404, 'Template preview not found.');
}

}
