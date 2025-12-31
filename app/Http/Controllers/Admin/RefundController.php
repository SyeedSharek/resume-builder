<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Models\User;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RefundController extends Controller
{
    public function index()
    {
        $stats = [
            'total_refunds' => Refund::count(),
            'pending_refunds' => Refund::where('status', 'pending')->count(),
            'approved_refunds' => Refund::where('status', 'approved')->count(),
            'rejected_refunds' => Refund::where('status', 'rejected')->count(),
            'total_amount' => Refund::where('status', 'approved')->sum('amount'),
            'pending_amount' => Refund::where('status', 'pending')->sum('amount'),
        ];

        return view('backend.admin.refunds.index', compact('stats'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        $invoices = Invoice::with('user')->select('id', 'user_id', 'invoice_number', 'total_amount')->get();
        return view('backend.admin.refunds.create', compact('users', 'invoices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:1000'
        ]);

        Refund::create([
            'user_id' => $request->user_id,
            'invoice_id' => $request->invoice_id,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('admin.refunds.index')->with('success', 'Refund created successfully');
    }

    public function getRefunds(Request $request)
    {
        $data = Refund::with(['user', 'invoice'])->select(['id', 'user_id', 'invoice_id', 'amount', 'reason', 'status', 'created_at']);

        if ($request->has('status') && $request->status != '') {
            $data->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('reason', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      })
                      ->orWhereHas('invoice', function($q) use ($search) {
                          $q->where('invoice_number', 'like', "%{$search}%");
                      });
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_info', function($row) {
                return '<div><strong>' . $row->user->name . '</strong><br><small class="text-muted">' . $row->user->email . '</small></div>';
            })
            ->addColumn('invoice_info', function($row) {
                return '<div><strong>' . $row->invoice->invoice_number . '</strong><br><small class="text-muted">$' . number_format($row->invoice->total_amount, 2) . '</small></div>';
            })
            ->addColumn('status_badge', function($row) {
                $badges = [
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger'
                ];
                return '<span class="badge bg-' . $badges[$row->status] . '">' . ucfirst($row->status) . '</span>';
            })
            ->addColumn('formatted_amount', function($row) {
                return '$' . number_format($row->amount, 2);
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.refunds.edit', $row->id);
                $showUrl = route('admin.refunds.show', $row->id);
                $deleteUrl = route('admin.refunds.destroy', $row->id);

                $actions = '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . $showUrl . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Refund</a></li>';

                if ($row->status === 'pending') {
                    $actions .= '<li><a class="dropdown-item text-success action-btn" data-url="' . route('admin.refunds.approve', $row->id) . '" data-action="approve"><i class="bi bi-check-circle"></i> Approve</a></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . route('admin.refunds.reject', $row->id) . '" data-action="reject"><i class="bi bi-x-circle"></i> Reject</a></li>';
                }


                    $actions .= '<li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-method="DELETE" data-confirm="Are you sure you want to delete this Refunds?"><i class="bi bi-trash"></i> Delete</a></li>';
                return $actions;
            })
            ->editColumn('created_at', function($row) {
                return $row->created_at->format('M d, Y');
            })
            ->rawColumns(['user_info', 'invoice_info', 'status_badge', 'action'])
            ->make(true);
    }

    public function show(Refund $refund)
    {
        $refund->load(['user', 'invoice']);
        return view('backend.admin.refunds.show', compact('refund'));
    }

    public function edit(Refund $refund)
    {
        $users = User::select('id', 'name', 'email')->get();
        $invoices = Invoice::with('user')->select('id', 'user_id', 'invoice_number', 'total_amount')->get();
        return view('backend.admin.refunds.edit', compact('refund', 'users', 'invoices'));
    }

    public function update(Request $request, Refund $refund)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:1000',
            'status' => 'required|in:pending,approved,rejected',
            'notes' => 'nullable|string|max:1000'
        ]);

        $refund->update($request->only(['user_id', 'invoice_id', 'amount', 'reason', 'status', 'notes']));
        return redirect()->route('admin.refunds.index')->with('success', 'Refund updated successfully');
    }

    public function destroy(Refund $refund)
    {
        $refund->delete();
        return response()->json(['success' => true, 'message' => 'Refund deleted successfully']);
    }

    public function approve(Refund $refund)
    {
        $refund->update(['status' => 'approved']);
        return response()->json(['success' => true, 'message' => 'Refund approved successfully']);
    }

    public function reject(Refund $refund)
    {
        $refund->update(['status' => 'rejected']);
        return response()->json(['success' => true, 'message' => 'Refund rejected successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $refundIds = $request->refund_ids;

        if (empty($refundIds)) {
            return response()->json(['success' => false, 'message' => 'No refunds selected']);
        }

        switch ($action) {
            case 'approve':
                Refund::whereIn('id', $refundIds)->update(['status' => 'approved']);
                return response()->json(['success' => true, 'message' => 'Refunds approved successfully']);

            case 'reject':
                Refund::whereIn('id', $refundIds)->update(['status' => 'rejected']);
                return response()->json(['success' => true, 'message' => 'Refunds rejected successfully']);

            case 'delete':
                Refund::whereIn('id', $refundIds)->delete();
                return response()->json(['success' => true, 'message' => 'Refunds deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $refunds = Refund::with(['user', 'invoice'])
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

        $filename = 'refunds_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($refunds) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Invoice', 'Amount', 'Reason', 'Status', 'Created At']);

            foreach ($refunds as $refund) {
                fputcsv($file, [
                    $refund->id,
                    $refund->user->name,
                    $refund->user->email,
                    $refund->invoice->invoice_number,
                    $refund->amount,
                    $refund->reason,
                    ucfirst($refund->status),
                    $refund->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
