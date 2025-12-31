@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Create Testimonial</h2>
                    <p class="text-muted mb-0">Add a new testimonial for your courses</p>
                </div>
                <a href="{{ route('instructor.testimonials.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6><i class="bi bi-exclamation-triangle"></i> Please fix the following errors:</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('instructor.testimonials.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_name" class="form-label fw-semibold">Student Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                                   id="student_name" name="student_name" value="{{ old('student_name') }}" required>
                            @error('student_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_email" class="form-label fw-semibold">Student Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('student_email') is-invalid @enderror" 
                                   id="student_email" name="student_email" value="{{ old('student_email') }}" required>
                            @error('student_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_position" class="form-label fw-semibold">Position</label>
                            <input type="text" class="form-control @error('student_position') is-invalid @enderror" 
                                   id="student_position" name="student_position" value="{{ old('student_position') }}">
                            @error('student_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_company" class="form-label fw-semibold">Company</label>
                            <input type="text" class="form-control @error('student_company') is-invalid @enderror" 
                                   id="student_company" name="student_company" value="{{ old('student_company') }}">
                            @error('student_company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="course_id" class="form-label fw-semibold">Course</label>
                            <select class="form-select @error('course_id') is-invalid @enderror" id="course_id" name="course_id">
                                <option value="">General Testimonial</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="type" class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="student" {{ old('type') == 'student' ? 'selected' : '' }}>Student</option>
                                <option value="course" {{ old('type') == 'course' ? 'selected' : '' }}>Course</option>
                                <option value="instructor" {{ old('type') == 'instructor' ? 'selected' : '' }}>Instructor</option>
                                <option value="saas" {{ old('type') == 'saas' ? 'selected' : '' }}>SaaS Platform</option>
                                <option value="recruiter_vendor" {{ old('type') == 'recruiter_vendor' ? 'selected' : '' }}>Recruiter/Vendor</option>
                                <option value="organization" {{ old('type') == 'organization' ? 'selected' : '' }}>Organization</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="rating" class="form-label fw-semibold">Rating <span class="text-danger">*</span></label>
                            <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating" required>
                                <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                                <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                                <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                                <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                                <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                            </select>
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Testimonial Content <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('content') is-invalid @enderror" 
                              id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                               {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_featured">
                            Featured Testimonial
                        </label>
                        <div class="form-text">Featured testimonials will be highlighted on your profile</div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Testimonial
                    </button>
                    <a href="{{ route('instructor.testimonials.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection