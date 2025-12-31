@extends('backend.vendor.layouts.app')

@section('title', 'Job Details')

@push('styles')
<style>
.job-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px 15px 0 0;
}
.stat-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-2px);
}
.info-item {
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f4;
}
.info-item:last-child {
    border-bottom: none;
}
.skill-badge {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}
.benefit-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 8px;
    border-left: 4px solid #667eea;
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="job-header p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-2 fw-bold">{{ $job->title }}</h2>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt me-2"></i>
                                <span class="me-4">{{ $job->location }}</span>
                                <i class="bi bi-clock me-2"></i>
                                <span class="me-4">{{ ucfirst($job->employment_type) }}</span>
                                <i class="bi bi-laptop me-2"></i>
                                <span>{{ ucfirst($job->work_type ?? 'on-site') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                @php
                                    $colors = ['active' => 'success', 'inactive' => 'warning', 'closed' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $colors[$job->status] ?? 'secondary' }} me-3 px-3 py-2">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.6rem;"></i>
                                    {{ ucfirst($job->status) }}
                                </span>
                                <small class="opacity-75">Posted {{ $job->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('vendor.jobs.edit', $job->id) }}" class="btn btn-light btn-sm me-2">
                                <i class="bi bi-pencil me-1"></i>Edit Job
                            </a>
                            <a href="{{ route('vendor.jobs.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-arrow-left me-1"></i>Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card text-center p-3">
                <div class="text-primary mb-2">
                    <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $job->jobApplications()->count() }}</h4>
                <small class="text-muted">Applications</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-3">
                <div class="text-success mb-2">
                    <i class="bi bi-eye-fill" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $job->views ?? 0 }}</h4>
                <small class="text-muted">Views</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-3">
                <div class="text-warning mb-2">
                    <i class="bi bi-currency-dollar" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold mb-1">
                    @if($job->salary_min && $job->salary_max)
                        ${{ number_format($job->salary_min) }}-{{ number_format($job->salary_max) }}
                    @elseif($job->salary_min)
                        ${{ number_format($job->salary_min) }}+
                    @else
                        N/A
                    @endif
                </h4>
                <small class="text-muted">Salary</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-3">
                <div class="text-info mb-2">
                    <i class="bi bi-calendar-event" style="font-size: 2rem;"></i>
                </div>
                <h4 class="fw-bold mb-1">
                    @if($job->deadline)
                        {{ $job->deadline->diffInDays() }}d
                    @else
                        ∞
                    @endif
                </h4>
                <small class="text-muted">Days Left</small>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Job Description -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Job Description</h5>
                    <div class="text-muted lh-lg">
                        {{ $job->description }}
                    </div>
                </div>
            </div>

            @if($job->requirements)
            <!-- Requirements -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Requirements</h5>
                    <div class="text-muted lh-lg">
                        {{ $job->requirements }}
                    </div>
                </div>
            </div>
            @endif

            @if($job->responsibilities)
            <!-- Responsibilities -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-briefcase me-2 text-primary"></i>Responsibilities</h5>
                    <div class="text-muted lh-lg">
                        {{ $job->responsibilities }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Skills -->
            @if($job->required_skills || $job->preferred_skills)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    @if($job->required_skills)
                    <h5 class="fw-bold mb-3"><i class="bi bi-gear me-2 text-primary"></i>Required Skills</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach($job->required_skills as $skill)
                            <span class="badge skill-badge text-white">{{ $skill }}</span>
                        @endforeach
                    </div>
                    @endif
                    
                    @if($job->preferred_skills)
                    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-success"></i>Preferred Skills</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($job->preferred_skills as $skill)
                            <span class="badge bg-light text-dark border">{{ $skill }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Benefits -->
            @if($job->benefits)
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-gift me-2 text-primary"></i>Benefits & Perks</h5>
                    <div class="row">
                        @foreach($job->benefits as $benefit)
                            <div class="col-md-6 mb-2">
                                <div class="benefit-item">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    {{ $benefit }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2 text-primary"></i>Job Information</h5>
                    
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Category</span>
                            <span class="fw-medium">{{ $job->jobCategory->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Job Type</span>
                            <span class="fw-medium">{{ $job->jobType->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Experience Level</span>
                            <span class="fw-medium">{{ $job->experience_level ?? 'N/A' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Remote Work</span>
                            <span class="fw-medium">
                                @if($job->is_remote)
                                    <i class="bi bi-check-circle-fill text-success"></i> Yes
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> No
                                @endif
                            </span>
                        </div>
                    </div>
                    
                    @if($job->deadline)
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Application Deadline</span>
                            <span class="fw-medium">{{ $job->deadline->format('M d, Y') }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <div class="info-item">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Featured</span>
                            <span class="fw-medium">
                                @if($job->is_featured)
                                    <i class="bi bi-star-fill text-warning"></i> Yes
                                @else
                                    <i class="bi bi-star text-muted"></i> No
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection