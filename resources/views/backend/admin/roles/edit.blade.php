{{-- 
    Admin Edit Role Page
    Professional form for editing existing roles
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Edit Role')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5 p-0">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
                <div class="text-center text-md-start">
                    <h1 class="page-title-admin">Edit Role: {{ $role->name }}</h1>
                    <p class="page-subtitle-admin">Modify role permissions and details</p>
                </div>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Roles
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Role Information</h4>
                    </div>
                    <div class="card-body-admin">
                        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name', $role->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" class="form-control @error('description') is-invalid @enderror" 
                                               id="description" name="description" value="{{ old('description', $role->description) }}" 
                                               placeholder="Brief description of the role">
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Permissions</label>
                                <div class="row">
                                    @foreach($permissions as $permission)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="permissions[]" value="{{ $permission->name }}" 
                                                       id="permission_{{ $permission->id }}"
                                                       {{ $role->hasPermissionTo($permission->name) || in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                    {{ ucwords(str_replace('.', ' ', $permission->name)) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Role Statistics</h5>
                    </div>
                    <div class="card-body-admin">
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
                    </div>
                </div>

                <div class="card card-admin mt-3">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Permission Groups</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="selectPermissionGroup('users')">
                                <i class="bi bi-people"></i> Select All User Permissions
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm w-100 mb-2" onclick="selectPermissionGroup('courses')">
                                <i class="bi bi-book"></i> Select All Course Permissions
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm w-100 mb-2" onclick="selectPermissionGroup('jobs')">
                                <i class="bi bi-briefcase"></i> Select All Job Permissions
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm w-100 mb-2" onclick="selectPermissionGroup('settings')">
                                <i class="bi bi-gear"></i> Select All Settings Permissions
                            </button>
                        </div>
                        <hr>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="selectAllPermissions()">
                                <i class="bi bi-check-all"></i> Select All
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearAllPermissions()">
                                <i class="bi bi-x-circle"></i> Clear All
                            </button>
                        </div>
                    </div>
                </div>

                @if($role->users()->count() > 0)
                <div class="card card-admin mt-3">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Assigned Users</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="list-group list-group-flush">
                            @foreach($role->users()->limit(5)->get() as $user)
                                <div class="list-group-item px-0 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; font-size: 12px;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-medium small">{{ $user->name }}</div>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if($role->users()->count() > 5)
                                <div class="list-group-item px-0 py-2 text-center">
                                    <small class="text-muted">and {{ $role->users()->count() - 5 }} more users...</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function selectPermissionGroup(group) {
            $('input[name="permissions[]"]').each(function() {
                if ($(this).val().startsWith(group + '.')) {
                    $(this).prop('checked', true);
                }
            });
        }

        function selectAllPermissions() {
            $('input[name="permissions[]"]').prop('checked', true);
        }

        function clearAllPermissions() {
            $('input[name="permissions[]"]').prop('checked', false);
        }
    </script>
@endpush