@extends('backend.vendor.layouts.app')

@section('title', 'Schedule Interview')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Schedule Interview</h2>
                        <p class="mb-0 opacity-75">Schedule a new interview with candidate</p>
                    </div>
                    <a href="{{ route('vendor.interviews.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-2"></i>Back to Interviews
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('vendor.interviews.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Job Application</label>
                                    <select class="form-select" name="job_application_id" required>
                                        <option value="">Select Application</option>
                                        <!-- Mock options -->
                                        <option value="1">John Doe - Senior Developer</option>
                                        <option value="2">Jane Smith - UI/UX Designer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Interview Date & Time</label>
                                    <input type="datetime-local" class="form-control" name="scheduled_at" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location/Meeting Link</label>
                            <input type="text" class="form-control" name="location" placeholder="Office address or meeting link" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Additional notes for the interview"></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('vendor.interviews.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Schedule Interview</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection