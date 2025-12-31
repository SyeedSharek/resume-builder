<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        $stats = [
            'total_roles' => Role::count(),
            'active_roles' => Role::where('is_active', true)->count(),
            'inactive_roles' => Role::where('is_active', false)->count(),
            'total_users' => User::count(),
            'assigned_users' => User::whereHas('roles')->count(),
            'unassigned_users' => User::whereDoesntHave('roles')->count(),
        ];

        return view('backend.admin.roles.index', compact('stats'));
    }

    public function create()
    {
        $permissions = \Spatie\Permission\Models\Permission::all();

        return view('backend.admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
        ]);

        $role = \Spatie\Permission\Models\Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function getRoles(Request $request)
    {
        $data = Role::with('permissions')->withCount('users')->select(['id', 'name', 'description', 'guard_name', 'is_active', 'created_at', 'updated_at']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $data->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('guard_name', 'like', "%{$search}%");
            });
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('role_icon', function($row) {
                $icons = [
                    'admin' => 'bi-shield-fill-check text-danger',
                    'customer' => 'bi-person-circle text-primary',
                    'instructor' => 'bi-mortarboard text-success',
                    'vendor' => 'bi-shop text-info'
                ];
                $icon = $icons[strtolower($row->name)] ?? 'bi-shield text-secondary';
                return '<i class="bi ' . $icon . ' fs-4"></i>';
            })
            ->addColumn('users_count', function($row) {
                $color = $row->users_count > 0 ? 'success' : 'secondary';
                return '<span class="badge bg-' . $color . '">' . $row->users_count . ' users</span>';
            })
            ->addColumn('permissions_count', function($row) {
                $count = $row->permissions ? $row->permissions->count() : 0;
                $color = $count > 0 ? 'info' : 'light text-dark';
                return '<span class="badge bg-' . $color . '">' . $count . ' permissions</span>';
            })
            ->addColumn('status', function($row) {
                return $row->is_active ?
                    '<span class="badge bg-success">Active</span>' :
                    '<span class="badge bg-secondary">Inactive</span>';
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.roles.edit', $row->id);
                $deleteUrl = route('admin.roles.destroy', $row->id);

                $actions = '<div class="dropdown">
                    <button class="btn btn-modern dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-modern">
                        <li><a class="dropdown-item" href="' . route('admin.roles.show', $row->id) . '"><i class="bi bi-eye"></i> View Details</a></li>
                        <li><a class="dropdown-item" href="' . $editUrl . '"><i class="bi bi-pencil"></i> Edit Role</a></li>
                        <li><hr class="dropdown-divider"></li>';

                // Protect core roles from deletion
                if (!in_array(strtolower($row->name), ['admin', 'customer', 'instructor', 'vendor']) && $row->users_count == 0) {
                    $actions .= '<li><a class="dropdown-item text-danger action-btn" data-url="' . $deleteUrl . '" data-method="DELETE" data-confirm="Are you sure you want to delete this role?"><i class="bi bi-trash"></i> Delete</a></li>';
                } else {
                    $reason = $row->users_count > 0 ? 'Has assigned users' : 'Protected role';
                    $actions .= '<li><a class="dropdown-item text-muted disabled"><i class="bi bi-shield-lock"></i> ' . $reason . '</a></li>';
                }

                $actions .= '</ul></div>';
                return $actions;
            })
            ->editColumn('created_at', function($row) {
                return $row->created_at->format('M d, Y');
            })
            ->editColumn('description', function($row) {
                return $row->description ? \Str::limit($row->description, 50) : '<em class="text-muted">No description</em>';
            })
            ->rawColumns(['role_icon', 'users_count', 'permissions_count', 'status', 'action', 'description'])
            ->make(true);
    }



    public function show(Role $role)
    {
        $role->load('users');
        return view('backend.admin.roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $permissions = \Spatie\Permission\Models\Permission::all();

        return view('backend.admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
        ]);

        $role->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = \Spatie\Permission\Models\Role::findOrFail($id);

        // Protect core roles
        if (in_array(strtolower($role->name), ['admin', 'customer', 'instructor', 'vendor'])) {
            return response()->json(['success' => false, 'message' => 'Cannot delete protected role']);
        }

        if ($role->users()->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Cannot delete role with assigned users']);
        }

        $role->delete();
        return response()->json(['success' => true, 'message' => 'Role deleted successfully']);
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $roleIds = $request->role_ids;

        if (empty($roleIds)) {
            return response()->json(['success' => false, 'message' => 'No roles selected']);
        }

        // Protect core roles
        $protectedRoles = Role::whereIn('id', $roleIds)
            ->whereIn('name', ['admin', 'customer', 'instructor', 'vendor'])
            ->pluck('name')
            ->toArray();

        if (!empty($protectedRoles)) {
            return response()->json(['success' => false, 'message' => 'Cannot perform action on protected roles: ' . implode(', ', $protectedRoles)]);
        }

        switch ($action) {
            case 'delete':
                $rolesWithUsers = Role::whereIn('id', $roleIds)->has('users')->count();
                if ($rolesWithUsers > 0) {
                    return response()->json(['success' => false, 'message' => 'Cannot delete roles with assigned users']);
                }
                Role::whereIn('id', $roleIds)->delete();
                return response()->json(['success' => true, 'message' => 'Roles deleted successfully']);

            default:
                return response()->json(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function export(Request $request)
    {
        $roles = Role::withCount('users')
            ->when($request->search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                           ->orWhere('description', 'like', "%{$search}%");
            })
            ->get();

        $filename = 'roles_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($roles) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Description', 'Users Count', 'Permissions Count', 'Created At']);

            foreach ($roles as $role) {
                fputcsv($file, [
                    $role->id,
                    $role->name,
                    $role->description ?? 'No description',
                    $role->users_count,
                    count($role->permissions ?? []),
                    $role->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
