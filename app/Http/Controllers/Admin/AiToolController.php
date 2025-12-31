<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiTool;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class AiToolController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tools' => AiTool::count(),
            'active_tools' => AiTool::where('is_active', true)->count(),
            'inactive_tools' => AiTool::where('is_active', false)->count(),
            'text_tools' => AiTool::where('category', 'text')->count(),
            'image_tools' => AiTool::where('category', 'image')->count(),
            'audio_tools' => AiTool::where('category', 'audio')->count(),
        ];

        return view('backend.admin.ai-tools.index', compact('stats'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('backend.admin.ai-tools.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:ai_tools',
            'description' => 'nullable|string',
            'category' => 'required|in:text,image,audio,video',
            'provider' => 'nullable|string',
            'role_access' => 'nullable|array',
            'request_limit' => 'nullable|integer|min:0',
            'cost_per_request' => 'nullable|numeric|min:0',
        ]);

        AiTool::create($request->all());
        return redirect()->route('admin.ai-tools.index')->with('success', 'AI Tool created successfully.');
    }

    public function getAiTools(Request $request)
    {
        $data = AiTool::select(['id', 'name', 'slug', 'description', 'category', 'provider', 'is_active', 'request_limit', 'cost_per_request', 'created_at']);

        if ($request->has('category') && $request->category != '') {
            $data->where('category', $request->category);
        }

        if ($request->has('status') && $request->status != '') {
            $data->where('is_active', $request->status === 'active');
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('tool_icon', function($row) {
                $icons = [
                    'text' => 'bi-file-text text-primary',
                    'image' => 'bi-image text-success',
                    'audio' => 'bi-music-note text-warning',
                    'video' => 'bi-camera-video text-danger'
                ];
                $icon = $icons[$row->category] ?? 'bi-gear text-secondary';
                return '<i class="bi ' . $icon . ' fs-4"></i>';
            })
            ->addColumn('category_badge', function($row) {
                $colors = ['text' => 'primary', 'image' => 'success', 'audio' => 'warning', 'video' => 'danger'];
                $color = $colors[$row->category] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->category) . '</span>';
            })
            ->addColumn('status_badge', function($row) {
                $color = $row->is_active ? 'success' : 'secondary';
                return '<span class="badge bg-' . $color . '">' . ($row->is_active ? 'Active' : 'Inactive') . '</span>';
            })
            ->addColumn('cost_display', function($row) {
                return $row->cost_per_request ? '$' . number_format($row->cost_per_request, 4) : 'Free';
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.ai-tools.edit', $row->id);
                $deleteUrl = route('admin.ai-tools.destroy', $row->id);

                return '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.ai-tools.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Tool</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-action="delete" data-confirm="Are you sure?"><i class="bi bi-trash"></i> Delete</a></li>
                    </ul></div>';
            })
            ->editColumn('created_at', function($row) {
                return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
            })
            ->editColumn('description', function($row) {
                return $row->description ? Str::limit($row->description, 50) : '<em class="text-muted">No description</em>';
            })
            ->rawColumns(['tool_icon', 'category_badge', 'status_badge', 'action', 'description'])
            ->make(true);
    }

    public function show(AiTool $aiTool)
    {
        return view('backend.admin.ai-tools.show', compact('aiTool'));
    }

    public function edit(AiTool $aiTool)
    {
        $roles = Role::all();
        return view('backend.admin.ai-tools.edit', compact('aiTool', 'roles'));
    }

    public function update(Request $request, AiTool $aiTool)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:ai_tools,slug,' . $aiTool->id,
            'description' => 'nullable|string',
            'category' => 'required|in:text,image,audio,video',
            'provider' => 'nullable|string',
            'role_access' => 'nullable|array',
            'request_limit' => 'nullable|integer|min:0',
            'cost_per_request' => 'nullable|numeric|min:0',
        ]);

        $aiTool->update($request->all());
        return redirect()->route('admin.ai-tools.index')->with('success', 'AI Tool updated successfully.');
    }

    public function destroy(AiTool $aiTool)
    {
        $aiTool->delete();
        return response()->json(['success' => true, 'message' => 'AI Tool deleted successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $toolIds = $request->input('tool_ids');

        // Normalize toolIds to an array (supports CSV string or single value)
        if (is_string($toolIds)) {
            $toolIds = array_filter(array_map('trim', explode(',', $toolIds)));
        }
        if (!is_array($toolIds)) {
            $toolIds = $toolIds ? [$toolIds] : [];
        }

        if (empty($toolIds)) {
            $message = 'No tools selected';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return redirect()->back()->with('error', $message);
        }

        $success = false;
        $message = 'Invalid action';

        switch ($action) {
            case 'activate':
                AiTool::whereIn('id', $toolIds)->update(['is_active' => true]);
                $message = 'Tools activated successfully';
                $success = true;
                break;

            case 'deactivate':
                AiTool::whereIn('id', $toolIds)->update(['is_active' => false]);
                $message = 'Tools deactivated successfully';
                $success = true;
                break;

            case 'delete':
                AiTool::whereIn('id', $toolIds)->delete();
                $message = 'Tools deleted successfully';
                $success = true;
                break;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => $success, 'message' => $message], $success ? 200 : 422);
        }

        $flashKey = $success ? 'success' : 'error';
        return redirect()->back()->with($flashKey, $message);
    }

    public function export(Request $request)
    {
        $tools = AiTool::when($request->category, function($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->status, function($query, $status) {
                return $query->where('is_active', $status === 'active');
            })
            ->get();

        $filename = 'ai_tools_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($tools) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Slug', 'Category', 'Provider', 'Status', 'Request Limit', 'Cost Per Request', 'Created At']);

            foreach ($tools as $tool) {
                fputcsv($file, [
                    $tool->id,
                    $tool->name,
                    $tool->slug,
                    $tool->category,
                    $tool->provider ?? 'N/A',
                    $tool->is_active ? 'Active' : 'Inactive',
                    $tool->request_limit ?? 'Unlimited',
                    $tool->cost_per_request ?? '0',
                    $tool->created_at ? $tool->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
