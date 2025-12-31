<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ApiKeyController extends Controller
{
    public function index()
    {
        $stats = [
            'total_keys' => ApiKey::count(),
            'active_keys' => ApiKey::where('is_active', true)->count(),
            'inactive_keys' => ApiKey::where('is_active', false)->count(),
            'ai_keys' => ApiKey::where('service_type', 'ai')->count(),
            'payment_keys' => ApiKey::where('service_type', 'payment')->count(),
            'storage_keys' => ApiKey::where('service_type', 'storage')->count(),
        ];

        return view('backend.admin.api-keys.index', compact('stats'));
    }

    public function create()
    {
        return view('backend.admin.api-keys.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:255',
            'service_type' => 'required|in:ai,payment,storage,communication',
            'api_key' => 'required|string',
            'secret_key' => 'nullable|string',
            'rate_limit' => 'nullable|integer|min:0',
            'region' => 'nullable|string',
        ]);

        ApiKey::create($request->all());
        return redirect()->route('admin.api-keys.index')->with('success', 'API Key created successfully.');
    }

    public function getApiKeys(Request $request)
    {
        $data = ApiKey::select(['id', 'name', 'provider', 'service_type', 'api_key', 'is_active', 'rate_limit', 'region', 'is_fallback', 'created_at']);
        
        if ($request->has('service_type') && $request->service_type != '') {
            $data->where('service_type', $request->service_type);
        }
        
        if ($request->has('status') && $request->status != '') {
            $data->where('is_active', $request->status === 'active');
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('provider', 'like', "%{$search}%");
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('service_icon', function($row) {
                $icons = [
                    'ai' => 'bi-robot text-primary',
                    'payment' => 'bi-credit-card text-success',
                    'storage' => 'bi-cloud text-info',
                    'communication' => 'bi-chat text-warning'
                ];
                $icon = $icons[$row->service_type] ?? 'bi-gear text-secondary';
                return '<i class="bi ' . $icon . ' fs-4"></i>';
            })
            ->addColumn('service_badge', function($row) {
                $colors = ['ai' => 'primary', 'payment' => 'success', 'storage' => 'info', 'communication' => 'warning'];
                $color = $colors[$row->service_type] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->service_type) . '</span>';
            })
            ->addColumn('status_badge', function($row) {
                $color = $row->is_active ? 'success' : 'secondary';
                return '<span class="badge bg-' . $color . '">' . ($row->is_active ? 'Active' : 'Inactive') . '</span>';
            })
            ->addColumn('masked_key', function($row) {
                return substr($row->api_key, 0, 8) . str_repeat('*', max(0, strlen($row->api_key) - 12)) . substr($row->api_key, -4);
            })
            ->addColumn('fallback_badge', function($row) {
                return $row->is_fallback ? '<span class="badge bg-warning">Fallback</span>' : '';
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.api-keys.edit', $row->id);
                $deleteUrl = route('admin.api-keys.destroy', $row->id);
                
                return '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.api-keys.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Key</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-action="delete" data-confirm="Are you sure?"><i class="bi bi-trash"></i> Delete</a></li>
                    </ul></div>';
            })
            ->editColumn('created_at', function($row) {
                return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
            })
            ->rawColumns(['service_icon', 'service_badge', 'status_badge', 'fallback_badge', 'action'])
            ->make(true);
    }

    public function show(ApiKey $apiKey)
    {
        return view('backend.admin.api-keys.show', compact('apiKey'));
    }

    public function edit(ApiKey $apiKey)
    {
        return view('backend.admin.api-keys.edit', compact('apiKey'));
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:255',
            'service_type' => 'required|in:ai,payment,storage,communication',
            'api_key' => 'required|string',
            'secret_key' => 'nullable|string',
            'rate_limit' => 'nullable|integer|min:0',
            'region' => 'nullable|string',
        ]);

        $apiKey->update($request->all());
        return redirect()->route('admin.api-keys.index')->with('success', 'API Key updated successfully.');
    }

    public function destroy(ApiKey $apiKey)
    {
        $apiKey->delete();
        
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'API Key deleted successfully']);
        }
        
        return redirect()->route('admin.api-keys.index')->with('success', 'API Key deleted successfully');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $keyIds = $request->key_ids;
        
        if (empty($keyIds)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'No keys selected']);
            }
            return back()->with('error', 'No keys selected');
        }
        
        $message = '';
        switch ($action) {
            case 'activate':
                ApiKey::whereIn('id', $keyIds)->update(['is_active' => true]);
                $message = 'API Keys activated successfully';
                break;
                
            case 'deactivate':
                ApiKey::whereIn('id', $keyIds)->update(['is_active' => false]);
                $message = 'API Keys deactivated successfully';
                break;
                
            case 'delete':
                ApiKey::whereIn('id', $keyIds)->delete();
                $message = 'API Keys deleted successfully';
                break;
                
            default:
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Invalid action']);
                }
                return back()->with('error', 'Invalid action');
        }
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        
        return back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $keys = ApiKey::when($request->service_type, function($query, $type) {
                return $query->where('service_type', $type);
            })
            ->when($request->status, function($query, $status) {
                return $query->where('is_active', $status === 'active');
            })
            ->get();

        $filename = 'api_keys_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($keys) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Provider', 'Service Type', 'Status', 'Rate Limit', 'Region', 'Is Fallback', 'Created At']);

            foreach ($keys as $key) {
                fputcsv($file, [
                    $key->id,
                    $key->name,
                    $key->provider,
                    $key->service_type,
                    $key->is_active ? 'Active' : 'Inactive',
                    $key->rate_limit ?? 'Unlimited',
                    $key->region ?? 'N/A',
                    $key->is_fallback ? 'Yes' : 'No',
                    $key->created_at ? $key->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}