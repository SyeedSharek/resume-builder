@extends('backend.instructor.layouts.app')

@section('title', 'Certificate Details')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-award text-primary me-2"></i>Certificate Details
                    </h1>
                    <p class="text-muted mb-0">View certificate information and details</p>
                </div>
                <div>
                    <a href="{{ route('instructor.certificates.edit', $certificate->id) }}" class="btn btn-primary me-2">
                        <i class="bi bi-pencil me-1"></i>Edit Certificate
                    </a>
                    <a href="{{ route('instructor.certificates.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Certificates
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Certificate Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-info-circle me-1"></i>Certificate Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Certificate Number:</label>
                            <p class="form-control-plaintext">{{ $certificate->certificate_number ?? 'Not assigned' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status:</label>
                            <p class="form-control-plaintext">{!! $certificate->status_badge !!}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student Name:</label>
                            <p class="form-control-plaintext">{{ $certificate->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student Email:</label>
                            <p class="form-control-plaintext">{{ $certificate->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Course Title:</label>
                            <p class="form-control-plaintext">{{ $certificate->course->title ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Course Category:</label>
                            <p class="form-control-plaintext">{{ $certificate->course->category->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Issued Date:</label>
                            <p class="form-control-plaintext">
                                {{ $certificate->issued_at ? $certificate->issued_at->format('F d, Y \a\t g:i A') : 'Not issued yet' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Created Date:</label>
                            <p class="form-control-plaintext">{{ $certificate->created_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Certificate Path:</label>
                            <p class="form-control-plaintext">{{ $certificate->certificate_path ?? 'Not generated' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Quick Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="bi bi-gear me-1"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($certificate->status === 'pending')
                            <form action="{{ route('instructor.certificates.update', $certificate->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="issued">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1"></i>Issue Certificate
                                </button>
                            </form>
                        @endif

                        @if($certificate->status === 'issued')
                            <form action="{{ route('instructor.certificates.update', $certificate->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="revoked">
                                <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Are you sure you want to revoke this certificate?')">
                                    <i class="bi bi-x-circle me-1"></i>Revoke Certificate
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('instructor.certificates.download', $certificate->id) }}" class="btn btn-info w-100">
                            <i class="bi bi-download me-1"></i>Download PDF
                        </a>

                        <button type="button" class="btn btn-secondary w-100">
                            <i class="bi bi-envelope me-1"></i>Send to Student
                        </button>
                    </div>
                </div>
            </div>

            <!-- Certificate Statistics -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-bar-chart me-1"></i>Certificate Stats
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="border-bottom pb-2">
                                <h5 class="text-primary mb-0">{{ $certificate->certificate_number ?? 'N/A' }}</h5>
                                <small class="text-muted">Certificate Number</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="text-success mb-0">{{ $certificate->issued_at ? $certificate->issued_at->diffForHumans() : 'Not issued' }}</h6>
                            <small class="text-muted">Issue Status</small>
                        </div>
                        <div class="col-6">
                            <h6 class="text-info mb-0">{{ $certificate->created_at->diffForHumans() }}</h6>
                            <small class="text-muted">Created</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection