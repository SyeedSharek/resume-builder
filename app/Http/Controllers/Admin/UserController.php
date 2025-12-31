<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
            'inactive_users' => User::whereNull('email_verified_at')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_users_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'new_users_month' => User::whereMonth('created_at', now()->month)->count(),
            'users_by_role' => User::selectRaw('role_id, COUNT(*) as count')->groupBy('role_id')->with('role')->get(),
        ];

        $roles = Role::get();

        return view('backend.admin.users.index', compact('stats', 'roles'));
    }

    public function create()
    {
        $roles = Role::get();
        return view('backend.admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'nullable|exists:roles,id',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'password' => bcrypt($request->password),
            'email_verified_at' => now()
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function getUsers(Request $request)
    {
        $data = User::with('role')->select(['id', 'name', 'email', 'email_verified_at', 'created_at', 'role_id', 'updated_at']);

        // Apply filters
        if ($request->has('role') && $request->role != '') {
            $data->where('role_id', $request->role);
        }

        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'active') {
                $data->whereNotNull('email_verified_at');
            } else {
                $data->whereNull('email_verified_at');
            }
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('avatar', function ($row) {
                $initial = strtoupper(substr($row->name, 0, 1));
                return '<div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;">' . $initial . '</div>';
            })
            ->addColumn('role_badge', function ($row) {
                if (!$row->role) return '<span class="badge bg-secondary">No Role</span>';
                $colors = ['admin' => 'danger', 'customer' => 'primary', 'instructor' => 'success', 'vendor' => 'info'];
                $color = $colors[$row->role->name] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->role->name) . '</span>';
            })
            ->addColumn('last_activity', function ($row) {
                return $row->updated_at->diffForHumans();
            })
            ->addColumn('status', function ($row) {
                return $row->email_verified_at ?
                    '<span class="badge bg-success">Active</span>' :
                    '<span class="badge bg-warning">Pending</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.users.edit', $row->id);
                $resetUrl = route('admin.users.reset-password', $row->id);
                $activateUrl = route('admin.users.activate', $row->id);
                $suspendUrl = route('admin.users.suspend', $row->id);
                $deleteUrl = route('admin.users.destroy', $row->id);

                $actions = '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.users.show', $row->id) . '"><i class="bi bi-eye"></i> View Profile</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit User</a></li>
                        <li><a class="dropdown-item action-btn" data-url="' . $resetUrl . '" data-action="reset"><i class="bi bi-key"></i> Reset Password</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#roleModal" data-user-id="' . $row->id . '"><i class="bi bi-shield"></i> Change Role</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-success action-btn" data-url="' . $activateUrl . '" data-action="activate"><i class="bi bi-check-circle"></i> Activate</a></li>';

                if ($row->id != 1) {
                                    $actions .= '<li>
                        <a class="dropdown-item text-warning action-btn"
                        data-url="' . $suspendUrl . '"
                        data-action="suspend">
                        <i class="bi bi-pause-circle"></i> Suspend
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-danger action-btn"
                        data-url="' . $deleteUrl . '"
                        data-method="DELETE"
                        data-confirm="Are you sure you want to delete this user?">
                        <i class="bi bi-trash"></i> Delete
                        </a>
                    </li>';
                                } else {
                                    $actions .= '<li>
                        <a class="dropdown-item text-muted disabled">
                            <i class="bi bi-shield-lock"></i> Protected User
                        </a>
                    </li>';
                }


                $actions .= '</ul></div>';
                return $actions;
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('M d, Y');
            })
            ->filterColumn('created_at', function ($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(created_at,'%M %d, %Y') like ?", ["%$keyword%"]);
            })
            ->rawColumns(['avatar', 'role_badge', 'status', 'action'])
            ->make(true);
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('backend.admin.users.show', compact('user'));
    }

    public function resetPassword(User $user)
    {
        $user->update(['password' => bcrypt('password123')]);
        return response()->json(['success' => true, 'message' => 'Password reset successfully']);
    }

    public function changeRole(Request $request, User $user)
    {
        $user->update(['role_id' => $request->role_id]);
        return response()->json(['success' => true, 'message' => 'Role changed successfully']);
    }

    public function activate(User $user)
    {
        $user->update(['email_verified_at' => now()]);
        return response()->json(['success' => true, 'message' => 'User activated successfully']);
    }

    public function suspend(User $user)
    {
        if ($user->id == 1) {
            return response()->json(['success' => false, 'message' => 'Cannot suspend protected user']);
        }
        $user->update(['email_verified_at' => null]);
        return response()->json(['success' => true, 'message' => 'User suspended successfully']);
    }

    public function edit(User $user)
    {
        $roles = Role::get();
        return view('backend.admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'nullable|exists:roles,id',
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|min:8|confirmed'
        ]);

        $data = $request->only(['name', 'email', 'role_id']);

        // Handle status
        $data['email_verified_at'] = $request->status === 'active' ? now() : null;

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($user->id == 1) {
            return response()->json(['success' => false, 'message' => 'Cannot delete protected user'], 403);
        }

        try {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete user: ' . $e->getMessage()], 500);
        }
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $userIds = $request->user_ids;

        if (empty($userIds)) {
            return response()->json(['success' => false, 'message' => 'No users selected']);
        }

        // Protect user ID 1
        if (in_array(1, $userIds) && in_array($action, ['delete', 'suspend'])) {
            return response()->json(['success' => false, 'message' => 'Cannot perform this action on protected user']);
        }

        switch ($action) {
            case 'activate':
                User::whereIn('id', $userIds)->update(['email_verified_at' => now()]);
                return response()->json(['success' => true, 'message' => 'Users activated successfully']);

            case 'suspend':
                User::whereIn('id', $userIds)->whereNotIn('id', [1])->update(['email_verified_at' => null]);
                return response()->json(['success' => true, 'message' => 'Users suspended successfully']);

            case 'delete':
                User::whereIn('id', $userIds)->whereNotIn('id', [1])->delete();
                return response()->json(['success' => true, 'message' => 'Users deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $users = User::with('role')
            ->when($request->role, function ($query, $role) {
                return $query->where('role_id', $role);
            })
            ->when($request->status, function ($query, $status) {
                if ($status == 'active') {
                    return $query->whereNotNull('email_verified_at');
                } else {
                    return $query->whereNull('email_verified_at');
                }
            })
            ->get();

        $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At', 'Last Activity']);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role ? $user->role->name : 'No Role',
                    $user->email_verified_at ? 'Active' : 'Inactive',
                    $user->created_at->format('Y-m-d H:i:s'),
                    $user->updated_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
