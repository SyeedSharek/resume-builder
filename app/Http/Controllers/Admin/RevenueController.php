<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revenue;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class RevenueController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Revenue::sum('amount'),
            'completed_revenue' => Revenue::where('status', 'completed')->sum('amount'),
            'pending_revenue' => Revenue::where('status', 'pending')->sum('amount'),
            'total_records' => Revenue::count(),
            'this_month' => Revenue::whereMonth('revenue_date', now()->month)->sum('amount'),
            'last_month' => Revenue::whereMonth('revenue_date', now()->subMonth()->month)->sum('amount'),
        ];

        return view('backend.admin.revenue.index', compact('stats'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('backend.admin.revenue.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'source_type' => 'required|string|max:255',
            'source_id' => 'nullable|integer',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'payment_method' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed,refunded',
            'revenue_date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $validated['commission_amount'] = ($validated['amount'] * ($validated['commission_rate'] ?? 0)) / 100;
        $validated['net_amount'] = $validated['amount'] - $validated['commission_amount'];

        Revenue::create($validated);
        return redirect()->route('admin.revenue.index')->with('success', 'Revenue record created successfully');
    }

    public function getRevenues(Request $request)
    {
        $data = Revenue::with('user')->select(['id', 'user_id', 'source_type', 'amount', 'net_amount', 'currency', 'status', 'revenue_date', 'created_at']);
        
        if ($request->has('status') && $request->status != '') {
            $data->where('status', $request->status);
        }
        
        if ($request->has('source') && $request->source != '') {
            $data->where('source_type', $request->source);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('transaction_id', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_name', function($row) {
                return $row->user ? $row->user->name : 'N/A';
            })
            ->addColumn('formatted_amount', function($row) {
                return number_format($row->amount, 2) . ' ' . strtoupper($row->currency);
            })
            ->addColumn('formatted_net_amount', function($row) {
                return number_format($row->net_amount, 2) . ' ' . strtoupper($row->currency);
            })
            ->addColumn('status_badge', function($row) {
                $badges = ['pending' => 'warning', 'completed' => 'success', 'failed' => 'danger', 'refunded' => 'secondary'];
                $class = $badges[$row->status] ?? 'secondary';
                return '<span class="badge bg-' . $class . '">' . ucfirst($row->status) . '</span>';
            })
            ->addColumn('source_display', function($row) {
                return ucfirst(str_replace('_', ' ', $row->source_type));
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.revenue.edit', $row->id);
                $deleteUrl = route('admin.revenue.destroy', $row->id);
                
                return '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.revenue.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Revenue</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-action="delete" data-confirm="Are you sure?"><i class="bi bi-trash"></i> Delete</a></li>
                    </ul></div>';
            })
            ->editColumn('revenue_date', function($row) {
                return $row->revenue_date->format('M d, Y');
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function show(Revenue $revenue)
    {
        $revenue->load('user');
        return view('backend.admin.revenue.show', compact('revenue'));
    }

    public function edit(Revenue $revenue)
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('backend.admin.revenue.edit', compact('revenue', 'users'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'source_type' => 'required|string|max:255',
            'source_id' => 'nullable|integer',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'payment_method' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed,refunded',
            'revenue_date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $validated['commission_amount'] = ($validated['amount'] * ($validated['commission_rate'] ?? 0)) / 100;
        $validated['net_amount'] = $validated['amount'] - $validated['commission_amount'];

        $revenue->update($validated);
        return redirect()->route('admin.revenue.index')->with('success', 'Revenue record updated successfully');
    }

    public function destroy(Revenue $revenue)
    {
        $revenue->delete();
        return response()->json(['success' => true, 'message' => 'Revenue record deleted successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $revenueIds = $request->revenue_ids;
        
        if (empty($revenueIds)) {
            return response()->json(['success' => false, 'message' => 'No revenue records selected']);
        }
        
        switch ($action) {
            case 'completed':
                Revenue::whereIn('id', $revenueIds)->update(['status' => 'completed']);
                return response()->json(['success' => true, 'message' => 'Revenue records marked as completed']);
                
            case 'pending':
                Revenue::whereIn('id', $revenueIds)->update(['status' => 'pending']);
                return response()->json(['success' => true, 'message' => 'Revenue records marked as pending']);
                
            case 'delete':
                Revenue::whereIn('id', $revenueIds)->delete();
                return response()->json(['success' => true, 'message' => 'Revenue records deleted successfully']);
                
            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $revenues = Revenue::with('user')
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->source, function($query, $source) {
                return $query->where('source_type', $source);
            })
            ->get();

        $filename = 'revenue_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($revenues) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Source Type', 'Amount', 'Net Amount', 'Currency', 'Status', 'Revenue Date', 'Created At']);

            foreach ($revenues as $revenue) {
                fputcsv($file, [
                    $revenue->id,
                    $revenue->user ? $revenue->user->name : 'N/A',
                    $revenue->source_type,
                    $revenue->amount,
                    $revenue->net_amount,
                    $revenue->currency,
                    $revenue->status,
                    $revenue->revenue_date->format('Y-m-d H:i:s'),
                    $revenue->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}