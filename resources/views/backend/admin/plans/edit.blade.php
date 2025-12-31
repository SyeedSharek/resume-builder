@extends('backend.admin.layouts.app')

@section('title', 'Edit Plan')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
        <div class="text-center text-md-start">
            <h1 class="page-title text-white">Edit Plan: {{ $plan->name }}</h1>
            <p class="page-subtitle text-white">Update subscription plan details and features</p>
        </div>
        <div class="d-flex gap-2 flex-row">
            <a href="{{ route('admin.plans.show', $plan) }}" class="btn btn-outline-light">
                <i class="bi bi-eye me-1"></i>View Plan
            </a>
            <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-1"></i>Back to Plans
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.plans.update', $plan) }}">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <!-- Basic Information -->
        <div class="col-lg-8">

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Plan Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $plan->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                       step="0.01" min="0" value="{{ old('price', $plan->price) }}" required>
                            </div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duration (Days) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror"
                                   min="1" value="{{ old('duration_days', $plan->duration_days) }}" required>
                            @error('duration_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $plan->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $plan->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="3" placeholder="Brief description of the plan">{{ old('description', $plan->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resume Features -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Resume Features</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Max Resumes <span class="text-danger">*</span></label>
                            <input type="number" name="max_resumes" class="form-control @error('max_resumes') is-invalid @enderror"
                                   min="-1" value="{{ old('max_resumes', $plan->max_resumes) }}" required>
                            <div class="form-text">Use -1 for unlimited</div>
                            @error('max_resumes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max Premium Templates <span class="text-danger">*</span></label>
                            <input type="number" name="max_premium_templates" class="form-control @error('max_premium_templates') is-invalid @enderror"
                                   min="-1" value="{{ old('max_premium_templates', $plan->max_premium_templates) }}" required>
                            <div class="form-text">Use -1 for unlimited</div>
                            @error('max_premium_templates')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="ai_resume_builder" value="0">
                                <input class="form-check-input" type="checkbox" name="ai_resume_builder" value="1"
                                       {{ old('ai_resume_builder', $plan->ai_resume_builder) ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    AI Resume Builder Access
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Features -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Job Features</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Max Job Applications <span class="text-danger">*</span></label>
                            <input type="number" name="max_job_applications" class="form-control @error('max_job_applications') is-invalid @enderror"
                                   min="-1" value="{{ old('max_job_applications', $plan->max_job_applications) }}" required>
                            <div class="form-text">Use -1 for unlimited</div>
                            @error('max_job_applications')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input type="hidden" name="premium_job_access" value="0">
                                <input class="form-check-input" type="checkbox" name="premium_job_access" value="1"
                                       {{ old('premium_job_access', $plan->premium_job_access) ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    Premium Job Access
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Features -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Course Features</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Max Course Enrollments <span class="text-danger">*</span></label>
                            <input type="number" name="max_course_enrollments" class="form-control @error('max_course_enrollments') is-invalid @enderror"
                                   min="-1" value="{{ old('max_course_enrollments', $plan->max_course_enrollments) }}" required>
                            <div class="form-text">Use -1 for unlimited</div>
                            @error('max_course_enrollments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Free Premium Courses <span class="text-danger">*</span></label>
                            <input type="number" name="free_premium_courses" class="form-control @error('free_premium_courses') is-invalid @enderror"
                                   min="-1" value="{{ old('free_premium_courses', $plan->free_premium_courses) }}" required>
                            <div class="form-text">Use -1 for unlimited</div>
                            @error('free_premium_courses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="premium_course_access" value="0">
                                <input class="form-check-input" type="checkbox" name="premium_course_access" value="1"
                                       {{ old('premium_course_access', $plan->premium_course_access) ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    Premium Course Access
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Settings -->
        <div class="col-lg-4">
            <div class="card m-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Plan Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_free" value="0">
                            <input class="form-check-input" type="checkbox" name="is_free" value="1"
                                   {{ old('is_free', $plan->is_free) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Free Plan
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_popular" value="0">
                            <input class="form-check-input" type="checkbox" name="is_popular" value="1"
                                   {{ old('is_popular', $plan->is_popular) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Popular Plan
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="profile_advertising" value="0">
                            <input class="form-check-input" type="checkbox" name="profile_advertising" value="1"
                                   {{ old('profile_advertising', $plan->profile_advertising) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Profile Advertising
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="priority_support" value="0">
                            <input class="form-check-input" type="checkbox" name="priority_support" value="1"
                                   {{ old('priority_support', $plan->priority_support) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Priority Support
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Stats -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Current Stats</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number">{{ $plan->subscriptions_count }}</div>
                                <div class="stat-text">Subscribers</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number">${{ number_format($plan->subscriptions_count * $plan->price, 0) }}</div>
                                <div class="stat-text">Revenue</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Plan Features</h5>
                </div>
                <div class="card-body">
                    <div id="features-container">
                        @if(old('features', $plan->features))
                            @foreach(old('features', $plan->features) as $feature)
                            <div class="input-group mb-2">
                                <input type="text" name="features[]" class="form-control" value="{{ $feature }}" placeholder="Enter feature">
                                <button type="button" class="btn btn-outline-danger remove-feature">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            @endforeach
                        @else
                            <div class="input-group mb-2">
                                <input type="text" name="features[]" class="form-control" placeholder="Enter feature">
                                <button type="button" class="btn btn-outline-danger remove-feature">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-feature">
                        <i class="bi bi-plus"></i> Add Feature
                    </button>
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Plan
                        </button>
                        <a href="{{ route('admin.plans.show', $plan) }}" class="btn btn-outline-info">
                            <i class="bi bi-eye me-1"></i>View Plan
                        </a>
                        <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<style>
.stat-box {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}
.stat-number {
    font-weight: 700;
    font-size: 1.25rem;
    color: #2563eb;
}
.stat-text {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.25rem;
}
@media (max-width: 576px) {
  .btn {
    font-size: 0.75rem; /* smaller text on mobile */
  }
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('add-feature').addEventListener('click', function() {
    const container = document.getElementById('features-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" name="features[]" class="form-control" placeholder="Enter feature">
        <button type="button" class="btn btn-outline-danger remove-feature">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-feature') || e.target.closest('.remove-feature')) {
        e.target.closest('.input-group').remove();
    }
});
</script>
@endpush
