<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PayoutController extends Controller
{
    public function index()
    {
        $stats = [
            'total_payouts' => Payout::count(),
            'pending_amount' => Payout::where('status', 'pending')->sum('amount'),
            'approved_amount' => Payout::where('status', 'approved')->sum('amount'),
            'paid_amount' => Payout::where('status', 'paid')->sum('amount'),
            'this_month' => Payout::whereMonth('created_at', now()->month)->sum('amount'),
            'last_month' => Payout::whereMonth('created_at', now()->subMonth()->month)->sum('amount'),
        ];

        return view('backend.admin.payouts.index', compact('stats'));
    }

    public function create()
    {
        $users = User::whereHas('roles', function($q) { $q->where('name', 'instructor'); })->get();
        return view('backend.admin.payouts.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'payment_details' => 'nullable|string',
            'status' => 'required|in:pending,processing,completed,failed',
            'notes' => 'nullable|string'
        ]);

        $validated['requested_at'] = now();
        if ($validated['status'] === 'paid') {
            $validated['processed_at'] = now();
        }

        Payout::create($validated);
        return redirect()->route('admin.payouts.index')->with('success', 'Payout created successfully');
    }

    public function getPayouts(Request $request)
    {
        $data = Payout::with('user')->select(['id', 'user_id', 'amount', 'payment_method', 'status', 'requested_at', 'processed_at', 'created_at']);

        if ($request->has('status') && $request->status != '') {
            $data->where('status', $request->status);
        }

        if ($request->has('method') && $request->method != '') {
            $data->where('payment_method', $request->method);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function ($query) use ($search) {
                $query->where('payment_details', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_name', function ($row) {
                return $row->user ? $row->user->name : 'N/A';
            })
            ->addColumn('user_email', function ($row) {
                return $row->user ? $row->user->email : 'N/A';
            })
            ->addColumn('formatted_amount', function ($row) {
                return '$' . number_format($row->amount, 2);
            })
            ->addColumn('status_badge', function ($row) {
                $badges = ['pending' => 'warning', 'approved' => 'info', 'paid' => 'success', 'rejected' => 'danger'];
                $class = $badges[$row->status] ?? 'secondary';
                return '<span class="badge bg-' . $class . '">' . ucfirst($row->status) . '</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.payouts.edit', $row->id);
                $deleteUrl = route('admin.payouts.destroy', $row->id);

                $actions = '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.payouts.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Payout</a></li>';

                if ($row->status === 'pending') {
                    $actions .= '<li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-success action-btn" data-url="' . route('admin.payouts.approve', $row->id) . '" data-action="approve"><i class="bi bi-check-circle"></i> Approve</a></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . route('admin.payouts.reject', $row->id) . '" data-action="reject"><i class="bi bi-x-circle"></i> Reject</a></li>';
                }

                if ($row->status === 'approved') {
                    $actions .= '<li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-success action-btn" data-url="' . route('admin.payouts.mark-paid', $row->id) . '" data-action="mark-paid"><i class="bi bi-cash"></i> Mark as Paid</a></li>';
                }

                $actions .= '<li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-action="delete" data-confirm="Are you sure?"><i class="bi bi-trash"></i> Delete</a></li>
                    </ul></div>';
                return $actions;
            })
            ->editColumn('requested_at', function ($row) {
                return $row->requested_at ? $row->requested_at->format('M d, Y') : 'N/A';
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function show(Payout $payout)
    {
        $payout->load('user');
        return view('backend.admin.payouts.show', compact('payout'));
    }

    public function edit(Payout $payout)
    {
        $users = User::whereHas('roles', function($q) { $q->where('name', 'instructor'); })->get();
        return view('backend.admin.payouts.edit', compact('payout', 'users'));
    }

    public function update(Request $request, Payout $payout)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'payment_details' => 'nullable|string',
            'status' => 'required|in:pending,processing,completed,failed',
            'notes' => 'nullable|string'
        ]);

        if ($validated['status'] === 'paid' && $payout->status !== 'paid') {
            $validated['processed_at'] = now();
        }

        $payout->update($validated);
        return redirect()->route('admin.payouts.index')->with('success', 'Payout updated successfully');
    }

    public function destroy(Payout $payout)
    {
        $payout->delete();
        return response()->json(['success' => true, 'message' => 'Payout deleted successfully']);
    }

    public function approve(Payout $payout)
    {
        $payout->update(['status' => 'approved']);
        return response()->json(['success' => true, 'message' => 'Payout approved successfully']);
    }

    public function reject(Payout $payout)
    {
        $payout->update(['status' => 'rejected']);
        return response()->json(['success' => true, 'message' => 'Payout rejected successfully']);
    }

    public function markPaid(Payout $payout)
    {
        $payout->update(['status' => 'paid', 'processed_at' => now()]);
        return response()->json(['success' => true, 'message' => 'Payout marked as paid successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $payoutIds = $request->payout_ids;

        if (empty($payoutIds)) {
            return response()->json(['success' => false, 'message' => 'No payouts selected']);
        }

        switch ($action) {
            case 'approve':
                Payout::whereIn('id', $payoutIds)->where('status', 'pending')->update(['status' => 'approved']);
                return response()->json(['success' => true, 'message' => 'Payouts approved successfully']);

            case 'reject':
                Payout::whereIn('id', $payoutIds)->where('status', 'pending')->update(['status' => 'rejected']);
                return response()->json(['success' => true, 'message' => 'Payouts rejected successfully']);

            case 'mark_paid':
                Payout::whereIn('id', $payoutIds)->where('status', 'approved')->update(['status' => 'paid', 'processed_at' => now()]);
                return response()->json(['success' => true, 'message' => 'Payouts marked as paid successfully']);

            case 'delete':
                Payout::whereIn('id', $payoutIds)->delete();
                return response()->json(['success' => true, 'message' => 'Payouts deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $payouts = Payout::with('user')
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->method, function ($query, $method) {
                return $query->where('payment_method', $method);
            })
            ->get();

        $filename = 'payouts_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($payouts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Email', 'Amount', 'Payment Method', 'Status', 'Requested At', 'Processed At']);

            foreach ($payouts as $payout) {
                fputcsv($file, [
                    $payout->id,
                    $payout->user ? $payout->user->name : 'N/A',
                    $payout->user ? $payout->user->email : 'N/A',
                    $payout->amount,
                    $payout->payment_method,
                    $payout->status,
                    $payout->requested_at ? $payout->requested_at->format('Y-m-d H:i:s') : 'N/A',
                    $payout->processed_at ? $payout->processed_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
