@extends('backend.instructor.layouts.app')

@section('title', 'Progress Details')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-graph-up text-primary me-2"></i>Progress Details
                    </h1>
                    <p class="text-muted mb-0">Detailed progress information for student</p>
                </div>
                <a href="{{ route('instructor.progress.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Progress
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Progress Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-info-circle me-1"></i>Progress Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student Name:</label>
                            <p class="form-control-plaintext">{{ $progress->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student Email:</label>
                            <p class="form-control-plaintext">{{ $progress->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Course:</label>
                            <p class="form-control-plaintext">{{ $progress->course->title ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lesson:</label>
                            <p class="form-control-plaintext">{{ $progress->lesson->title ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status:</label>
                            <p class="form-control-plaintext">{!! $progress->progress_badge !!}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Completed:</label>
                            <p class="form-control-plaintext">{{ $progress->completed ? 'Yes' : 'No' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Last Activity:</label>
                            <p class="form-control-plaintext">{{ $progress->updated_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Started:</label>
                            <p class="form-control-plaintext">{{ $progress->created_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Last Updated:</label>
                            <p class="form-control-plaintext">{{ $progress->updated_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Statistics -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="bi bi-bar-chart me-1"></i>Progress Stats
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="border-bottom pb-2">
                                <h3 class="text-primary mb-0">{{ $progress->completed ? 'Completed' : 'In Progress' }}</h3>
                                <small class="text-muted">Status</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="text-success mb-0">{{ $progress->created_at->diffForHumans() }}</h6>
                            <small class="text-muted">Started</small>
                        </div>
                        <div class="col-6">
                            <h6 class="text-info mb-0">{{ $progress->updated_at->diffForHumans() }}</h6>
                            <small class="text-muted">Last Activity</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Information -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-book me-1"></i>Course Details
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Course:</strong><br>
                        <small class="text-muted">{{ $progress->course->title ?? 'N/A' }}</small>
                    </div>
                    <div class="mb-3">
                        <strong>Category:</strong><br>
                        <small class="text-muted">{{ $progress->course->category->name ?? 'N/A' }}</small>
                    </div>
                    <div class="mb-3">
                        <strong>Level:</strong><br>
                        <small class="text-muted">{{ $progress->course->level ?? 'N/A' }}</small>
                    </div>
                    @if($progress->lesson)
                    <div class="mb-3">
                        <strong>Current Lesson:</strong><br>
                        <small class="text-muted">{{ $progress->lesson->title }}</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection