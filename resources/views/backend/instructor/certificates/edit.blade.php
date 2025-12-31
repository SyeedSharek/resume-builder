@extends('backend.instructor.layouts.app')

@section('title', 'Edit Certificate')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-pencil text-primary me-2"></i>Edit Certificate
                    </h1>
                    <p class="text-muted mb-0">Update certificate status and information</p>
                </div>
                <div>
                    <a href="{{ route('instructor.certificates.show', $certificate->id) }}" class="btn btn-info me-2">
                        <i class="bi bi-eye me-1"></i>View Certificate
                    </a>
                    <a href="{{ route('instructor.certificates.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Certificates
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-award me-1"></i>Certificate Details
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('instructor.certificates.update', $certificate->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Read-only Information -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Student Name:</label>
                                <p class="form-control-plaintext bg-light p-2 rounded">{{ $certificate->user->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Course Title:</label>
                                <p class="form-control-plaintext bg-light p-2 rounded">{{ $certificate->course->title ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Certificate Number:</label>
                                <p class="form-control-plaintext bg-light p-2 rounded">{{ $certificate->certificate_number ?? 'Not assigned' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Current Status:</label>
                                <p class="form-control-plaintext bg-light p-2 rounded">{!! $certificate->status_badge !!}</p>
                            </div>
                        </div>

                        <!-- Editable Fields -->
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="bi bi-gear me-1"></i>Update Certificate</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">New Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="pending" {{ $certificate->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="issued" {{ $certificate->status == 'issued' ? 'selected' : '' }}>Issued</option>
                                    <option value="revoked" {{ $certificate->status == 'revoked' ? 'selected' : '' }}>Revoked</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small>
                                        <strong>Pending:</strong> Certificate is prepared but not yet issued<br>
                                        <strong>Issued:</strong> Certificate is active and available to student<br>
                                        <strong>Revoked:</strong> Certificate has been cancelled or withdrawn
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Update Certificate
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Certificate Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-info-circle me-1"></i>Certificate Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Created:</strong><br>
                        <small class="text-muted">{{ $certificate->created_at->format('F d, Y \a\t g:i A') }}</small>
                    </div>
                    <div class="mb-3">
                        <strong>Last Updated:</strong><br>
                        <small class="text-muted">{{ $certificate->updated_at->format('F d, Y \a\t g:i A') }}</small>
                    </div>
                    @if($certificate->issued_at)
                    <div class="mb-3">
                        <strong>Issued Date:</strong><br>
                        <small class="text-muted">{{ $certificate->issued_at->format('F d, Y \a\t g:i A') }}</small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Status Change Guidelines -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>Important Notes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <small>
                            <strong>Status Change Effects:</strong><br>
                            • Changing to "Issued" will set the issue date<br>
                            • "Revoked" certificates cannot be restored<br>
                            • Students will be notified of status changes<br>
                            • Certificate downloads depend on "Issued" status
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection