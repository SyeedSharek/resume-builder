@extends('backend.vendor.layouts.app')

@section('title', 'Create Job')

@push('styles')
<style>
.form-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 4px solid #007bff;
}
.form-section h6 {
    color: #007bff;
    font-weight: 600;
    margin-bottom: 15px;
}
.skill-input {
    border: 1px dashed #dee2e6;
    border-radius: 6px;
    padding: 10px;
    background: #fff;
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Create New Job Listing</h5>
                        <a href="{{ route('vendor.jobs.index') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back to Jobs
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('vendor.jobs.store') }}" method="POST" id="jobForm">
                        @csrf

                        <!-- Basic Information -->
                        <div class="form-section">
                            <h6><i class="bi bi-info-circle me-2"></i>Basic Information</h6>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">Job Title *</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                               id="title" name="title" value="{{ old('title') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="positions_available" class="form-label fw-bold">Positions Available</label>
                                        <input type="number" class="form-control" id="positions_available" name="positions_available"
                                               value="{{ old('positions_available', 1) }}" min="1">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="job_category_id" class="form-label fw-bold">Category *</label>
                                        <select class="form-select @error('job_category_id') is-invalid @enderror"
                                                id="job_category_id" name="job_category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('job_category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('job_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="job_type_id" class="form-label fw-bold">Job Type *</label>
                                        <select class="form-select @error('job_type_id') is-invalid @enderror"
                                                id="job_type_id" name="job_type_id" required>
                                            <option value="">Select Type</option>
                                            @foreach($types as $type)
                                                <option value="{{ $type->id }}" {{ old('job_type_id') == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('job_type_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location & Work Type -->
                        <div class="form-section">
                            <h6><i class="bi bi-geo-alt me-2"></i>Location & Work Type</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="city" class="form-label fw-bold">City *</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                               id="city" name="city" value="{{ old('city') }}" required>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="state" class="form-label fw-bold">State</label>
                                        <input type="text" class="form-control" id="state" name="state" value="{{ old('state') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="country" class="form-label fw-bold">Country *</label>
                                        <input type="text" class="form-control @error('country') is-invalid @enderror"
                                               id="country" name="country" value="{{ old('country') }}" required>
                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="employment_type" class="form-label fw-bold">Employment Type *</label>
                                        <select class="form-select" id="employment_type" name="employment_type" required>
                                            <option value="full-time" {{ old('employment_type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                            <option value="part-time" {{ old('employment_type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                            <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                            <option value="freelance" {{ old('employment_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                            <option value="internship" {{ old('employment_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="work_type" class="form-label fw-bold">Work Type *</label>
                                        <select class="form-select" id="work_type" name="work_type" required>
                                            <option value="on-site" {{ old('work_type') == 'on-site' ? 'selected' : '' }}>On-site</option>
                                            <option value="remote" {{ old('work_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                                            <option value="hybrid" {{ old('work_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="priority" class="form-label fw-bold">Priority</label>
                                        <select class="form-select" id="priority" name="priority">
                                            <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Experience & Skills -->
                        <div class="form-section">
                            <h6><i class="bi bi-person-badge me-2"></i>Experience & Skills</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="experience_level" class="form-label fw-bold">Experience Level *</label>
                                        <select class="form-select" id="experience_level" name="experience_level" required>
                                            <option value="entry" {{ old('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                            <option value="junior" {{ old('experience_level') == 'junior' ? 'selected' : '' }}>Junior</option>
                                            <option value="mid" {{ old('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                            <option value="senior" {{ old('experience_level') == 'senior' ? 'selected' : '' }}>Senior</option>
                                            <option value="lead" {{ old('experience_level') == 'lead' ? 'selected' : '' }}>Lead</option>
                                            <option value="executive" {{ old('experience_level') == 'executive' ? 'selected' : '' }}>Executive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="min_experience_years" class="form-label fw-bold">Min Experience (Years)</label>
                                        <input type="number" class="form-control" id="min_experience_years" name="min_experience_years"
                                               value="{{ old('min_experience_years', 0) }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="max_experience_years" class="form-label fw-bold">Max Experience (Years)</label>
                                        <input type="number" class="form-control" id="max_experience_years" name="max_experience_years"
                                               value="{{ old('max_experience_years') }}" min="0">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="required_skills" class="form-label fw-bold">Required Skills</label>
                                        <div class="skill-input">
                                            <input type="text" class="form-control" id="required_skills" name="required_skills"
                                                   placeholder="Enter skills separated by commas" value="{{ old('required_skills') }}">
                                            <small class="text-muted">Separate skills with commas (e.g., PHP, Laravel, JavaScript)</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="preferred_skills" class="form-label fw-bold">Preferred Skills</label>
                                        <div class="skill-input">
                                            <input type="text" class="form-control" id="preferred_skills" name="preferred_skills"
                                                   placeholder="Enter preferred skills separated by commas" value="{{ old('preferred_skills') }}">
                                            <small class="text-muted">Nice to have skills</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Compensation -->
                        <div class="form-section">
                            <h6><i class="bi bi-currency-dollar me-2"></i>Compensation & Benefits</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="salary_min" class="form-label fw-bold">Min Salary</label>
                                        <input type="number" class="form-control" id="salary_min" name="salary_min"
                                               value="{{ old('salary_min') }}" step="0.01">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="salary_max" class="form-label fw-bold">Max Salary</label>
                                        <input type="number" class="form-control" id="salary_max" name="salary_max"
                                               value="{{ old('salary_max') }}" step="0.01">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="salary_type" class="form-label fw-bold">Salary Type</label>
                                        <select class="form-select" id="salary_type" name="salary_type">
                                            <option value="yearly" {{ old('salary_type') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                            <option value="monthly" {{ old('salary_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                            <option value="hourly" {{ old('salary_type') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="form-check mt-4">
                                            <input class="form-check-input" type="checkbox" id="salary_negotiable" name="salary_negotiable"
                                                   {{ old('salary_negotiable') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold" for="salary_negotiable">
                                                Negotiable
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="benefits" class="form-label fw-bold">Benefits</label>
                                <div class="skill-input">
                                    <input type="text" class="form-control" id="benefits" name="benefits"
                                           placeholder="Enter benefits separated by commas" value="{{ old('benefits') }}">
                                    <small class="text-muted">e.g., Health Insurance, Paid Time Off, Remote Work</small>
                                </div>
                            </div>
                        </div>

                        <!-- Job Details -->
                        <div class="form-section">
                            <h6><i class="bi bi-file-text me-2"></i>Job Details</h6>
                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Job Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="requirements" class="form-label fw-bold">Requirements</label>
                                <textarea class="form-control" id="requirements" name="requirements" rows="4">{{ old('requirements') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="responsibilities" class="form-label fw-bold">Responsibilities</label>
                                <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4">{{ old('responsibilities') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="deadline" class="form-label fw-bold">Application Deadline</label>
                                        <input type="date" class="form-control" id="deadline" name="deadline" value="{{ old('deadline') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label fw-bold">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('vendor.jobs.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Create Job Listing
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
