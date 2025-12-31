<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiQuota;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AiQuotaController extends Controller
{
    public function index()
    {
        $stats = [
            'total_quotas' => AiQuota::count(),
            'active_quotas' => AiQuota::where('is_active', true)->count(),
            'inactive_quotas' => AiQuota::where('is_active', false)->count(),
            'request_quotas' => AiQuota::where('quota_type', 'request')->count(),
            'token_quotas' => AiQuota::where('quota_type', 'token')->count(),
            'storage_quotas' => AiQuota::where('quota_type', 'storage')->count(),
        ];

        return view('backend.admin.ai-quotas.index', compact('stats'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('backend.admin.ai-quotas.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'nullable|exists:roles,id',
            'quota_type' => 'required|in:request,token,storage,time',
            'limit_value' => 'required|integer|min:0',
            'period' => 'required|in:daily,weekly,monthly,yearly',
            'overage_cost' => 'nullable|numeric|min:0',
        ]);

        AiQuota::create($request->all());
        return redirect()->route('admin.ai-quotas.index')->with('success', 'AI Quota created successfully.');
    }

    public function getAiQuotas(Request $request)
    {
        $data = AiQuota::with('role')->select(['id', 'name', 'role_id', 'quota_type', 'limit_value', 'period', 'is_active', 'overage_cost', 'allow_overage', 'created_at']);

        if ($request->has('quota_type') && $request->quota_type != '') {
            $data->where('quota_type', $request->quota_type);
        }

        if ($request->has('status') && $request->status != '') {
            $data->where('is_active', $request->status === 'active');
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('quota_icon', function ($row) {
                $icons = [
                    'request' => 'bi-arrow-repeat text-primary',
                    'token' => 'bi-coin text-warning',
                    'storage' => 'bi-hdd text-info',
                    'time' => 'bi-clock text-success'
                ];
                $icon = $icons[$row->quota_type] ?? 'bi-gear text-secondary';
                return '<i class="bi ' . $icon . ' fs-4"></i>';
            })
            ->addColumn('role_badge', function ($row) {
                if (!$row->role) return '<span class="badge bg-secondary">All Roles</span>';
                $colors = ['admin' => 'danger', 'customer' => 'primary', 'instructor' => 'success', 'vendor' => 'info'];
                $color = $colors[$row->role->name] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->role->name) . '</span>';
            })
            ->addColumn('quota_display', function ($row) {
                $units = ['request' => 'requests', 'token' => 'tokens', 'storage' => 'MB', 'time' => 'minutes'];
                $unit = $units[$row->quota_type] ?? 'units';
                return number_format($row->limit_value) . ' ' . $unit . '/' . $row->period;
            })
            ->addColumn('status_badge', function ($row) {
                $color = $row->is_active ? 'success' : 'secondary';
                return '<span class="badge bg-' . $color . '">' . ($row->is_active ? 'Active' : 'Inactive') . '</span>';
            })
            ->addColumn('overage_display', function ($row) {
                if (!$row->allow_overage) return '<span class="text-muted">Not allowed</span>';
                return '$' . number_format($row->overage_cost, 4) . ' per unit';
            })

            ->addColumn('action', function ($row) {
                $editUrl = route('admin.ai-quotas.edit', $row->id);
                $deleteUrl = route('admin.ai-quotas.destroy', $row->id);

                return '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.ai-quotas.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Quota</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger action-btn"
                            data-url="' . $deleteUrl . '"
                            data-method="DELETE"
                            data-confirm="Are you sure you want to delete this user?">
                            <i class="bi bi-trash"></i> Delete
                            </a>
                        </li>
                    </ul>
                </div>';
                        })


            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('M d, Y') : 'N/A';
            })
            ->rawColumns(['quota_icon', 'role_badge', 'status_badge', 'overage_display', 'action'])
            ->make(true);
    }

    public function show(AiQuota $aiQuota)
    {
        $aiQuota->load('role');
        return view('backend.admin.ai-quotas.show', compact('aiQuota'));
    }

    public function edit(AiQuota $aiQuota)
    {
        $roles = Role::all();
        return view('backend.admin.ai-quotas.edit', compact('aiQuota', 'roles'));
    }

    public function update(Request $request, AiQuota $aiQuota)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'nullable|exists:roles,id',
            'quota_type' => 'required|in:request,token,storage,time',
            'limit_value' => 'required|integer|min:0',
            'period' => 'required|in:daily,weekly,monthly,yearly',
            'overage_cost' => 'nullable|numeric|min:0',
        ]);

        $aiQuota->update($request->all());
        return redirect()->route('admin.ai-quotas.index')->with('success', 'AI Quota updated successfully.');
    }

    public function destroy(AiQuota $aiQuota)
    {
        $aiQuota->delete();
        return response()->json(['success' => true, 'message' => 'AI Quota deleted successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $quotaIds = $request->quota_ids;

        if (empty($quotaIds)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'No quotas selected']);
            }
            return redirect()->back()->with('error', 'No quotas selected');
        }

        switch ($action) {
            case 'activate':
                AiQuota::whereIn('id', $quotaIds)->update(['is_active' => true]);
                $message = 'AI Quota activated successfully';
                break;

            case 'deactivate':
                AiQuota::whereIn('id', $quotaIds)->update(['is_active' => false]);
                $message = 'AI Quota deactivated successfully';
                break;

            case 'delete':
                AiQuota::whereIn('id', $quotaIds)->delete();
                $message = 'AI Quota deleted successfully';
                break;

            default:
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Invalid action']);
                }
                return redirect()->back()->with('error', 'Invalid action');
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $quotas = AiQuota::with('role')
            ->when($request->quota_type, function ($query, $type) {
                return $query->where('quota_type', $type);
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('is_active', $status === 'active');
            })
            ->get();

        $filename = 'ai_quotas_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($quotas) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Role', 'Quota Type', 'Limit Value', 'Period', 'Status', 'Overage Cost', 'Allow Overage', 'Created At']);

            foreach ($quotas as $quota) {
                fputcsv($file, [
                    $quota->id,
                    $quota->name,
                    $quota->role ? $quota->role->name : 'All Roles',
                    $quota->quota_type,
                    $quota->limit_value,
                    $quota->period,
                    $quota->is_active ? 'Active' : 'Inactive',
                    $quota->overage_cost ?? '0',
                    $quota->allow_overage ? 'Yes' : 'No',
                    $quota->created_at ? $quota->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
