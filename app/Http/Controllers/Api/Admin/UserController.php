<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends BaseApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/admin/users",
     *     tags={"Admin Management"},
     *     summary="List all users",
     *     description="Get paginated list of all users with search and filtering",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="page", in="query", description="Page number", @OA\Schema(type="integer", example=1)),
     *     @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", example=15)),
     *     @OA\Parameter(name="search", in="query", description="Search in name and email", @OA\Schema(type="string")),
     *     @OA\Parameter(name="role", in="query", description="Filter by role", @OA\Schema(type="string", enum={"admin", "customer", "instructor", "vendor"})),
     *     @OA\Parameter(name="status", in="query", description="Filter by status", @OA\Schema(type="boolean")),
     *     @OA\Response(
     *         response=200,
     *         description="Users retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/User")),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="pagination", type="object",
     *                     @OA\Property(property="current_page", type="integer", example=1),
     *                     @OA\Property(property="total", type="integer", example=100)
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = User::with(['profile', 'subscription']);
        
        $searchParams = $this->getSearchParams($request);
        $filters = $this->getFilterParams($request, ['role', 'status', 'email_verified_at']);
        $paginationParams = $this->getPaginationParams($request);
        
        $query = $this->applySearch($query, $searchParams['search'], ['name', 'email']);
        $query = $this->applyFilters($query, $filters);
        $query = $this->applySorting($query, $searchParams['sort_by'], $searchParams['sort_order']);
        
        $users = $query->paginate($paginationParams['per_page']);
        
        return $this->paginated($users->through(fn($user) => new UserResource($user)));
    }

    public function show(User $user)
    {
        return $this->resource(new UserResource($user->load(['profile', 'subscription', 'resumes', 'applications'])));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(['admin', 'customer', 'instructor', 'vendor'])],
            'status' => 'boolean'
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);

        return $this->resource(new UserResource($user), 'User created successfully', 201);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:users,email,' . $user->id,
            'role' => Rule::in(['admin', 'customer', 'instructor', 'vendor']),
            'status' => 'boolean'
        ]);

        $user->update($validated);

        return $this->resource(new UserResource($user), 'User updated successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return $this->success(null, 'User deleted successfully');
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $users = User::whereIn('id', $validated['user_ids']);

        switch ($validated['action']) {
            case 'delete':
                $users->delete();
                break;
            case 'activate':
                $users->update(['status' => true]);
                break;
            case 'deactivate':
                $users->update(['status' => false]);
                break;
        }

        return $this->success(null, 'Bulk action completed successfully');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => !$user->status]);
        return $this->resource(new UserResource($user), 'User status updated');
    }
}