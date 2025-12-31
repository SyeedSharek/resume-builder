@extends('backend.instructor.layouts.app')

@section('title', 'Issue New Certificate')

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="bi bi-plus-circle text-primary me-2"></i>Issue New Certificate
                        </h1>
                        <p class="text-muted mb-0">Issue a completion certificate to a student</p>
                    </div>
                    <a href="{{ route('instructor.certificates.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Certificates
                    </a>
                </div>
            </div>
        </div>

        <!-- Create Form -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-award me-1"></i>Certificate Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('instructor.certificates.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="course_id" class="form-label">Course <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('course_id') is-invalid @enderror" id="course_id"
                                        name="course_id" required>
                                        <option value="">Select Course</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}"
                                                {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="user_id" class="form-label">Student <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" id="user_id"
                                        name="user_id" required style="max-height: 200px; overflow-y: auto;">
                                        <option value="">Select Student</option>
                                        @foreach ($enrollments as $enrollment)
                                            <option value="{{ $enrollment->user->id }}"
                                                {{ old('user_id') == $enrollment->user->id ? 'selected' : '' }}>
                                                {{ $enrollment->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status"
                                        name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="issued" {{ old('status') == 'issued' ? 'selected' : '' }}>Issued
                                        </option>
                                        <option value="revoked" {{ old('status') == 'revoked' ? 'selected' : '' }}>Revoked
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>Issue Certificate
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">
                            <i class="bi bi-info-circle me-1"></i>Certificate Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6><i class="bi bi-lightbulb me-1"></i>Certificate Guidelines</h6>
                            <ul class="mb-0 small">
                                <li>Select the course for which you want to issue the certificate</li>
                                <li>Choose the student who completed the course</li>
                                <li>Set status to "Issued" to immediately issue the certificate</li>
                                <li>Use "Pending" for certificates that need review</li>
                                <li>Certificate number will be auto-generated</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
