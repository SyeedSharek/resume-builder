<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;

        $stats = [
            'total' => User::where('company_id', $companyId)->where('role_id', 'employee')->count(),
            'active' => User::where('company_id', $companyId)->where('role_id', 'employee')->where('status', 'active')->count(),
            'inactive' => User::where('company_id', $companyId)->where('role_id', 'employee')->where('status', 'inactive')->count(),
            'recent' => User::where('company_id', $companyId)->where('role_id', 'employee')->where('created_at', '>=', now()->subDays(30))->count()
        ];

        if (request()->ajax()) {
            $employees = User::where('company_id', $companyId)
                ->where('role_id', 'employee')
                ->when(request('status'), function($q) {
                    $q->where('status', request('status'));
                })
                ->when(request('search')['value'], function($q) {
                    $search = request('search')['value'];
                    $q->where(function($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->get();

            return datatables($employees)
                ->addColumn('status_badge', function($employee) {
                    $class = $employee->status === 'active' ? 'success' : 'secondary';
                    return "<span class='badge bg-{$class}'>" . ucfirst($employee->status) . "</span>";
                })
                ->addColumn('actions', function($employee) {
                    return '
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editEmployee(' . $employee->id . ')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteEmployee(' . $employee->id . ')">
                            <i class="bi bi-trash"></i>
                        </button>
                    ';
                })
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        return view('backend.vendor.employees.index', compact('stats'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'status' => 'required|in:active,inactive'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => auth()->user()->company_id,
            'status' => $request->status
        ]);

        return response()->json(['success' => true, 'message' => 'Employee added successfully']);
    }

    public function show($id)
    {
        $employee = User::where('company_id', auth()->user()->company_id)
            ->where('role', 'employee')
            ->findOrFail($id);

        return response()->json($employee);
    }

    public function update(Request $request, $id)
    {
        $employee = User::where('company_id', auth()->user()->company_id)
            ->where('role', 'employee')
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'status' => 'required|in:active,inactive'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return response()->json(['success' => true, 'message' => 'Employee updated successfully']);
    }

    public function destroy($id)
    {
        $employee = User::where('company_id', auth()->user()->company_id)
            ->where('role', 'employee')
            ->findOrFail($id);

        $employee->delete();

        return response()->json(['success' => true, 'message' => 'Employee deleted successfully']);
    }
}
