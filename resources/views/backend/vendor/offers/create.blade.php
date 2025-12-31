@extends('backend.vendor.layouts.app')

@section('title', 'Create Job Offer')
@section('page-title', 'Create Job Offer')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Create Job Offer</h1>
                    <p class="text-muted mb-0">Create a professional job offer for selected candidate</p>
                </div>
                <a href="{{ route('vendor.offers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Offers
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow border-0">
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-25 me-3">
                            <i class="bi bi-file-earmark-plus text-white"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">New Job Offer</h5>
                            <small class="opacity-75">Fill in the details to create a professional offer</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('vendor.offers.store') }}" method="POST" id="offerForm">
                        @csrf

                        <!-- Candidate Selection -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-person-check text-primary me-2"></i>
                                <h6 class="mb-0">Candidate Selection</h6>
                            </div>
                            <div class="section-body">
                                <div class="row">
                                    <div class="col-12">
                                        <label for="job_application_id" class="form-label fw-semibold">Select Candidate *</label>
                                        <select class="form-select form-select-lg @error('job_application_id') is-invalid @enderror" id="job_application_id" name="job_application_id" required>
                                            <option value="">Choose a shortlisted candidate...</option>
                                            @foreach($applications as $application)
                                                <option value="{{ $application->id }}" {{ old('job_application_id') == $application->id ? 'selected' : '' }}>
                                                    {{ $application->user->name }} - {{ $application->jobListing->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('job_application_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Select from shortlisted candidates only</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Offer Details -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-currency-dollar text-success me-2"></i>
                                <h6 class="mb-0">Offer Details</h6>
                            </div>
                            <div class="section-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="salary" class="form-label fw-semibold">Annual Salary ($) *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light"><i class="bi bi-currency-dollar"></i></span>
                                            <input type="number" class="form-control @error('salary') is-invalid @enderror" id="salary" name="salary" value="{{ old('salary') }}" required min="0" step="1000" placeholder="75000">
                                        </div>
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label fw-semibold">Start Date *</label>
                                        <input type="date" class="form-control form-control-lg @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="expiry_date" class="form-label fw-semibold">Offer Expires *</label>
                                        <input type="date" class="form-control form-control-lg @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                        @error('expiry_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Candidate must respond by this date</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Benefits & Terms -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-gift text-info me-2"></i>
                                <h6 class="mb-0">Benefits & Terms</h6>
                            </div>
                            <div class="section-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="benefits" class="form-label fw-semibold">Benefits & Perks</label>
                                        <textarea class="form-control @error('benefits') is-invalid @enderror" id="benefits" name="benefits" rows="5" placeholder="• Health insurance
• Dental & vision coverage
• 401k matching
• Flexible work hours
• Remote work options
• Professional development">{{ old('benefits') }}</textarea>
                                        @error('benefits')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="terms" class="form-label fw-semibold">Terms & Conditions</label>
                                        <textarea class="form-control @error('terms') is-invalid @enderror" id="terms" name="terms" rows="5" placeholder="• Full-time employment
• 90-day probation period
• At-will employment
• Standard company policies apply
• Background check required">{{ old('terms') }}</textarea>
                                        @error('terms')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-sticky text-warning me-2"></i>
                                <h6 class="mb-0">Additional Notes</h6>
                            </div>
                            <div class="section-body">
                                <div class="row">
                                    <div class="col-12">
                                        <label for="notes" class="form-label fw-semibold">Special Conditions or Notes</label>
                                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Any additional information, special conditions, or notes for this offer...">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Optional: Add any special conditions or additional information</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                            <a href="{{ route('vendor.offers.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-primary btn-lg me-2" onclick="previewOffer()">
                                    <i class="bi bi-eye me-2"></i>Preview
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Create Offer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.section-card {
    border: 1px solid #e3e6f0;
    border-radius: 10px;
    overflow: hidden;
}
.section-header {
    background: #f8f9fc;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    align-items: center;
}
.section-body {
    padding: 1.5rem;
}
.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.input-group-text {
    border-color: #e3e6f0;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-set expiry date (7 days from today if not set)
    if (!$('#expiry_date').val()) {
        const expiryDate = new Date();
        expiryDate.setDate(expiryDate.getDate() + 7);
        $('#expiry_date').val(expiryDate.toISOString().split('T')[0]);
    }
});

function previewOffer() {
    Swal.fire('Info', 'Preview functionality will be implemented soon.', 'info');
}
</script>
@endpush
