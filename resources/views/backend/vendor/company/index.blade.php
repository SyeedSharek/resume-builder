@extends('backend.vendor.layouts.app')

@section('title', 'Company Profile')
@section('page-title', 'Company Profile')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Active Jobs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_jobs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-briefcase fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Applications</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['applications'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-file-earmark-text fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Jobs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['jobs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-list-ul fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Employees</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['employees'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Company Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-building me-2"></i>Company Information
                    </h6>
                    <a href="{{ route('vendor.company.edit', $company->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Profile
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            @if($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" alt="Company Logo" class="company-logo mb-3">
                            @else
                                <div class="company-logo-placeholder mb-3">
                                    <i class="bi bi-building display-4 text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h4 class="text-primary mb-3">{{ $company->name }}</h4>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <i class="bi bi-envelope me-2 text-muted"></i>
                                        <strong>Email:</strong> {{ $company->email }}
                                    </p>
                                    @if($company->phone)
                                    <p class="mb-2">
                                        <i class="bi bi-telephone me-2 text-muted"></i>
                                        <strong>Phone:</strong> {{ $company->phone }}
                                    </p>
                                    @endif
                                    @if($company->website)
                                    <p class="mb-2">
                                        <i class="bi bi-globe me-2 text-muted"></i>
                                        <strong>Website:</strong> 
                                        <a href="{{ $company->website }}" target="_blank" class="text-primary">{{ $company->website }}</a>
                                    </p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if($company->industry)
                                    <p class="mb-2">
                                        <i class="bi bi-gear me-2 text-muted"></i>
                                        <strong>Industry:</strong> {{ $company->industry }}
                                    </p>
                                    @endif
                                    @if($company->company_size)
                                    <p class="mb-2">
                                        <i class="bi bi-people me-2 text-muted"></i>
                                        <strong>Company Size:</strong> {{ $company->company_size }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($company->description)
                    <hr>
                    <div class="mt-3">
                        <h6 class="text-dark">About Company</h6>
                        <p class="text-muted">{{ $company->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Address Information -->
            @if($company->address || $company->city || $company->state || $company->country)
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-geo-alt me-2"></i>Address Information
                    </h6>
                </div>
                <div class="card-body">
                    @if($company->address)
                    <p class="mb-2">
                        <i class="bi bi-house me-2 text-muted"></i>
                        <strong>Address:</strong> {{ $company->address }}
                    </p>
                    @endif
                    
                    <div class="row">
                        @if($company->city)
                        <div class="col-md-3">
                            <p class="mb-2">
                                <strong>City:</strong> {{ $company->city }}
                            </p>
                        </div>
                        @endif
                        @if($company->state)
                        <div class="col-md-3">
                            <p class="mb-2">
                                <strong>State:</strong> {{ $company->state }}
                            </p>
                        </div>
                        @endif
                        @if($company->country)
                        <div class="col-md-3">
                            <p class="mb-2">
                                <strong>Country:</strong> {{ $company->country }}
                            </p>
                        </div>
                        @endif
                        @if($company->postal_code)
                        <div class="col-md-3">
                            <p class="mb-2">
                                <strong>Postal Code:</strong> {{ $company->postal_code }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('vendor.jobs.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i>Post New Job
                        </a>
                        
                        <a href="{{ route('vendor.jobs.index') }}" class="btn btn-info">
                            <i class="bi bi-briefcase me-2"></i>Manage Jobs
                        </a>
                        
                        <a href="{{ route('vendor.applications.index') }}" class="btn btn-primary">
                            <i class="bi bi-file-earmark-text me-2"></i>View Applications
                        </a>
                        
                        <a href="{{ route('vendor.candidates.index') }}" class="btn btn-warning">
                            <i class="bi bi-people me-2"></i>Browse Candidates
                        </a>
                    </div>
                </div>
            </div>

            <!-- Company Stats -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-graph-up me-2"></i>Company Overview
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-6 border-end">
                                <h4 class="text-success">{{ $stats['active_jobs'] }}</h4>
                                <small class="text-muted">Active Jobs</small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-info">{{ $stats['applications'] }}</h4>
                                <small class="text-muted">Applications</small>
                            </div>
                        </div>
                        <hr>
                        <p class="text-muted mb-0">
                            <i class="bi bi-calendar me-2"></i>
                            Member since {{ $company->created_at->format('M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.card { transition: all 0.3s ease; }
.card:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; }
.company-logo {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    border: 3px solid #e3e6f0;
}
.company-logo-placeholder {
    width: 120px;
    height: 120px;
    background: #f8f9fc;
    border-radius: 10px;
    border: 3px solid #e3e6f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
</style>
@endpush