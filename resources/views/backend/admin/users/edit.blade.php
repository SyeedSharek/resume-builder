{{-- 
    Edit User Page
    Form to edit user information with validation and role assignment
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Edit User')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-admin">Edit User</h1>
                <p class="page-subtitle-admin">Update user information and settings</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">User Information</h5>
                </div>
                <div class="card-body-admin">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select class="form-select @error('role_id') is-invalid @enderror" name="role_id">
                                        <option value="">No Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" 
                                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status">
                                        <option value="active" {{ old('status', $user->email_verified_at ? 'active' : 'inactive') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $user->email_verified_at ? 'active' : 'inactive') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h6>Change Password (Optional)</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">User Details</h5>
                </div>
                <div class="card-body-admin">
                    <div class="text-center mb-3">
                        <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-person" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    
                    <div class="user-info">
                        <p><strong>User ID:</strong> {{ $user->id }}</p>
                        <p><strong>Created:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y') }}</p>
                        @if($user->email_verified_at)
                            <p><strong>Verified:</strong> {{ $user->email_verified_at->format('M d, Y') }}</p>
                        @endif
                    </div>

                    @if($user->id == 1)
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-shield-lock"></i>
                            <strong>Protected User</strong><br>
                            This is a system administrator account with special protections.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection