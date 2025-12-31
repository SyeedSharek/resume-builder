{{-- 
    User Profile View Page
    Role-specific design with different layouts and information based on user role
--}}
@extends('backend.admin.layouts.app')

@section('title', auto_lang('backend.user_profile'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
<div class="container-fluid mt-5 p-0 p-md-5">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
            <div>
                <h1 class="page-title-admin">{{ auto_lang('backend.user_profile') }}</h1>
                <p class="page-subtitle-admin">{{ $user->name }} - {{ ucfirst($user->role->name ?? 'No Role') }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> {{ auto_lang('backend.back_to_users') }}
            </a>
        </div>
    </div>

    @if($user->role && $user->role->name === 'admin')
        @include('backend.admin.users.partials.admin-profile', ['user' => $user])
    @elseif($user->role && $user->role->name === 'customer')
        @include('backend.admin.users.partials.customer-profile', ['user' => $user])
    @elseif($user->role && $user->role->name === 'instructor')
        @include('backend.admin.users.partials.instructor-profile', ['user' => $user])
    @elseif($user->role && $user->role->name === 'vendor')
        @include('backend.admin.users.partials.vendor-profile', ['user' => $user])
    @else
        @include('backend.admin.users.partials.default-profile', ['user' => $user])
    @endif
</div>
@endsection