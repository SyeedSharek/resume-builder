{{-- 
    Admin Role Details Page
    Professional view for role details and assigned users
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Role Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5 p-0">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
                <div class="text-center text-md-start">
                    <h1 class="page-title-admin">Role: {{ $role->name }}</h1>
                    <p class="page-subtitle-admin">View role details and assigned users</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Role
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Roles
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Role Information --}}
            <div class="col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Role Information</h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="text-center mb-4">
                            @php
                                $icons = [
                                    'admin' => 'bi-shield-fill-check text-danger',
                                    'customer' => 'bi-person-circle text-primary', 
                                    'instructor' => 'bi-mortarboard text-success',
                                    'vendor' => 'bi-shop text-info'
                                ];
                                $icon = $icons[strtolower($role->name)] ?? 'bi-shield text-secondary';
                            @endphp
                            <i class="bi {{ $icon }}" style="font-size: 4rem;"></i>
                            <h3 class="mt-2">{{ $role->name }}</h3>
                            @if($role->description)
                                <p class="text-muted">{{ $role->description }}</p>
                            @endif
                        </div>

                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h4 class="text-primary mb-0">{{ $role->users()->count() }}</h4>
                                    <small class="text-muted">Assigned Users</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="text-info mb-0">{{ count($role->permissions ?? []) }}</h4>
                                <small class="text-muted">Permissions</small>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <strong>Created:</strong> {{ $role->created_at->format('M d, Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Last Updated:</strong> {{ $role->updated_at->format('M d, Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Status:</strong> 
                            @if($role->users()->count() > 0)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Permissions --}}
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Permissions ({{ count($role->permissions ?? []) }})</h4>
                    </div>
                    <div class="card-body-admin">
                        @if(!empty($role->permissions))
                            @php
                                $groupedPermissions = [];
                                foreach($role->permissions as $permission) {
                                    // Support both Permission model instances and plain string permission names
                                    $name = is_string($permission) ? $permission : ($permission->name ?? '');
                                    $parts = explode('.', $name);
                                    $group = $parts[0] ?? 'general';
                                    $groupedPermissions[$group][] = $name;
                                }
                            @endphp

                            <div class="row">
                                @foreach($groupedPermissions as $group => $permissions)
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-uppercase text-muted mb-3">
                                            @switch($group)
                                                @case('users')
                                                    <i class="bi bi-people text-primary"></i> User Management
                                                    @break
                                                @case('roles')
                                                    <i class="bi bi-shield text-warning"></i> Role Management
                                                    @break
                                                @case('courses')
                                                    <i class="bi bi-book text-success"></i> Course Management
                                                    @break
                                                @case('jobs')
                                                    <i class="bi bi-briefcase text-info"></i> Job Management
                                                    @break
                                                @case('settings')
                                                    <i class="bi bi-gear text-secondary"></i> Settings
                                                    @break
                                                @case('analytics')
                                                    <i class="bi bi-graph-up text-primary"></i> Analytics
                                                    @break
                                                @case('reports')
                                                    <i class="bi bi-file-text text-info"></i> Reports
                                                    @break
                                                @default
                                                    <i class="bi bi-key text-muted"></i> {{ ucfirst($group) }}
                                            @endswitch
                                        </h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($permissions as $permission)
                                                <span class="badge bg-white text-dark border py-2 px-3 shadow-sm d-inline-flex align-items-center" style="min-width:160px;">
                                                    <i class="bi bi-check-circle text-success me-2"></i>
                                                    <span class="small text-truncate" style="max-width:120px;">
                                                        {{ ucwords(str_replace(['.', '_'], [' ', ' '], $permission)) }}
                                                    </span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-shield-x display-4 text-muted mb-3"></i>
                                <h5 class="text-muted">No Permissions Assigned</h5>
                                <p class="text-muted">This role has no specific permissions assigned.</p>
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add Permissions
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Assigned Users --}}
                @if($role->users()->count() > 0)
                <div class="card card-admin mt-4">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Assigned Users ({{ $role->users()->count() }})</h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($role->users()->paginate(10) as $user)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; font-size: 14px;">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $user->name }}</div>
                                                        <small class="text-muted">ID: {{ $user->id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if($user->email_verified_at)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($role->users()->count() > 10)
                            <div class="d-flex justify-content-center mt-3">
                                {{ $role->users()->paginate(10)->links() }}
                            </div>
                        @endif
                    </div>
                </div>
                @else
                <div class="card card-admin mt-4">
                    <div class="card-body-admin text-center py-5">
                        <i class="bi bi-people display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No Users Assigned</h5>
                        <p class="text-muted">This role has no users assigned to it yet.</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Assign Users
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection