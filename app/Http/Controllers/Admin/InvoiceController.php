<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InvoiceController extends Controller
{
    public function index()
    {
        $stats = [
            'total_invoices' => Invoice::count(),
            'pending_invoices' => Invoice::where('status', 'pending')->count(),
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount'),
            'pending_amount' => Invoice::where('status', 'pending')->sum('total_amount'),
        ];

        return view('backend.admin.invoices.index', compact('stats'));
    }

    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        $orders = Order::with('user')->select('id', 'user_id', 'total')->get();
        return view('backend.admin.invoices.create', compact('users', 'orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000'
        ]);

        $taxAmount = $request->tax_amount ?? 0;
        $totalAmount = $request->amount + $taxAmount;

        Invoice::create([
            'user_id' => $request->user_id,
            'order_id' => $request->order_id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'amount' => $request->amount,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice created successfully');
    }

    public function getInvoices(Request $request)
    {
        $data = Invoice::with(['user', 'order'])->select(['id', 'user_id', 'order_id', 'invoice_number', 'total_amount', 'status', 'due_date', 'created_at']);

        if ($request->has('status') && $request->status != '') {
            $data->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_info', function($row) {
                return '<div><strong>' . $row->user->name . '</strong><br><small class="text-muted">' . $row->user->email . '</small></div>';
            })
            ->addColumn('status_badge', function($row) {
                return '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->status) . '</span>';
            })
            ->addColumn('formatted_amount', function($row) {
                return $row->formatted_amount;
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.invoices.edit', $row->id);
                $showUrl = route('admin.invoices.show', $row->id);
                $deleteUrl = route('admin.invoices.destroy', $row->id);

                $actions = '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . $showUrl . '"><i class="bi bi-eye"></i> View Invoice</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Invoice</a></li>';

                if ($row->status === 'pending') {
                    $actions .= '<li><a class="dropdown-item text-success action-btn" data-url="' . route('admin.invoices.mark-paid', $row->id) . '" data-action="mark-paid"><i class="bi bi-check-circle"></i> Mark as Paid</a></li>';
                }


                     $actions .= '<li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-method="DELETE" data-confirm="Are you sure you want to delete this user?"><i class="bi bi-trash"></i> Delete</a></li>';
                return $actions;
            })
            ->editColumn('due_date', function($row) {
                return $row->due_date->format('M d, Y');
            })
            ->editColumn('created_at', function($row) {
                return $row->created_at->format('M d, Y');
            })
            ->rawColumns(['user_info', 'status_badge', 'action'])
            ->make(true);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['user', 'order']);
        return view('backend.admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $users = User::select('id', 'name', 'email')->get();
        $orders = Order::with('user')->select('id', 'user_id', 'total')->get();
        return view('backend.admin.invoices.edit', compact('invoice', 'users', 'orders'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,paid,overdue,cancelled',
            'due_date' => 'required|date',
            'notes' => 'nullable|string|max:1000'
        ]);

        $taxAmount = $request->tax_amount ?? 0;
        $totalAmount = $request->amount + $taxAmount;

        $data = $request->only(['user_id', 'order_id', 'amount', 'tax_amount', 'status', 'due_date', 'notes']);
        $data['total_amount'] = $totalAmount;

        if ($request->status === 'paid' && $invoice->status !== 'paid') {
            $data['paid_at'] = now();
        } elseif ($request->status !== 'paid') {
            $data['paid_at'] = null;
        }

        $invoice->update($data);
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return response()->json(['success' => true, 'message' => 'Invoice deleted successfully']);
    }

    public function markPaid(Invoice $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
        return response()->json(['success' => true, 'message' => 'Invoice marked as paid']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $invoiceIds = $request->invoice_ids;

        if (empty($invoiceIds)) {
            return response()->json(['success' => false, 'message' => 'No invoices selected']);
        }

        switch ($action) {
            case 'mark-paid':
                Invoice::whereIn('id', $invoiceIds)->update([
                    'status' => 'paid',
                    'paid_at' => now()
                ]);
                return response()->json(['success' => true, 'message' => 'Invoices marked as paid']);

            case 'mark-overdue':
                Invoice::whereIn('id', $invoiceIds)->update(['status' => 'overdue']);
                return response()->json(['success' => true, 'message' => 'Invoices marked as overdue']);

            case 'delete':
                Invoice::whereIn('id', $invoiceIds)->delete();
                return response()->json(['success' => true, 'message' => 'Invoices deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $invoices = Invoice::with(['user', 'order'])
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

        $filename = 'invoices_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($invoices) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Invoice Number', 'User', 'Email', 'Amount', 'Tax', 'Total', 'Status', 'Due Date', 'Created At']);

            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->id,
                    $invoice->invoice_number,
                    $invoice->user->name,
                    $invoice->user->email,
                    $invoice->amount,
                    $invoice->tax_amount,
                    $invoice->total_amount,
                    ucfirst($invoice->status),
                    $invoice->due_date->format('Y-m-d'),
                    $invoice->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
