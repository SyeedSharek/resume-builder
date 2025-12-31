<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Role::query();
        
        $searchParams = $this->getSearchParams($request);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['name', 'description']);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $roles = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($roles);
    }

    public function show(Role $role)
    {
        return $this->success($role->load('permissions'), 'Role retrieved successfully');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $role = Role::create($validated);
        
        if (isset($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return $this->success($role->load('permissions'), 'Role created successfully', 201);
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $role->update($validated);
        
        if (isset($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return $this->success($role->load('permissions'), 'Role updated successfully');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return $this->error('Cannot delete role with assigned users', null, 422);
        }

        $role->delete();
        return $this->success(null, 'Role deleted successfully');
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete',
            'role_ids' => 'required|array',
            'role_ids.*' => 'exists:roles,id'
        ]);

        $roles = Role::whereIn('id', $validated['role_ids']);

        if ($validated['action'] === 'delete') {
            // Check if any role has users
            if ($roles->whereHas('users')->exists()) {
                return $this->error('Cannot delete roles with assigned users', null, 422);
            }
            $roles->delete();
        }

        return $this->success(null, 'Bulk action completed successfully');
    }
}