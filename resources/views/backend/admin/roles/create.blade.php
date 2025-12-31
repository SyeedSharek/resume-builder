{{-- 
    Admin Create Role Page
    Professional form for creating new roles
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Create Role')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5 p-0">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-center">
                <div class="text-center text-md-start">
                    <h1 class="page-title-admin">Create New Role</h1>
                    <p class="page-subtitle-admin">Define a new role with specific permissions</p>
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
                        <form action="{{ route('admin.roles.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Role Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text"
                                            class="form-control @error('description') is-invalid @enderror" id="description"
                                            name="description" value="{{ old('description') }}"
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
                                    @foreach ($permissions as $permission)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                                    value="{{ $permission->name }}" id="permission_{{ $permission->id }}"
                                                    {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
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
                                    <i class="bi bi-check-circle"></i> Create Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Permission Groups</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2"
                                onclick="selectPermissionGroup('users')">
                                <i class="bi bi-people"></i> Select All User Permissions
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm w-100 mb-2"
                                onclick="selectPermissionGroup('courses')">
                                <i class="bi bi-book"></i> Select All Course Permissions
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm w-100 mb-2"
                                onclick="selectPermissionGroup('jobs')">
                                <i class="bi bi-briefcase"></i> Select All Job Permissions
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm w-100 mb-2"
                                onclick="selectPermissionGroup('settings')">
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
                <div class="card card-admin mt-3 shadow-sm border-0">
                    <div class="card-header-admin bg-light d-flex align-items-center">
                        <h5 class="card-title-admin mb-0">
                            <i class="bi bi-lightbulb text-warning me-2"></i> Tips
                        </h5>
                    </div>
                    <div class="card-body-admin">
                        <ul class="list-unstyled small mb-0">
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-info-circle text-info me-2 fs-5"></i>
                                <span class="align-self-center">Role names should be unique and descriptive</span>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-shield-check text-success me-2 fs-5"></i>
                                <span class="align-self-center">Assign only necessary permissions</span>
                            </li>
                            <li class="d-flex align-items-start">
                                <i class="bi bi-people text-primary me-2 fs-5"></i>
                                <span class="align-self-center">Consider user workflow when setting permissions</span>
                            </li>
                        </ul>
                    </div>
                </div>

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
