@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-warning bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-pencil-square text-white fs-5"></i>
                    </div>
                </div>
                <div>
                    <h2 class="fw-bold mb-1 text-warning">Edit Course</h2>
                    <p class="text-muted mb-0">Update your course content and settings</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('instructor.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" id="course-form">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Basic Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Course Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title"
                               value="{{ old('title', $course->title) }}" placeholder="e.g. Complete Web Development Bootcamp">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select class="form-select @error('course_category_id') is-invalid @enderror" name="course_category_id">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('course_category_id', $course->course_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Short Description</label>
                        <textarea class="form-control @error('short_description') is-invalid @enderror" name="short_description"
                                  rows="2" placeholder="Brief overview that appears in course listings...">{{ old('short_description', $course->short_description) }}</textarea>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description"
                                  rows="6" placeholder="Detailed course content, learning outcomes, and what students will achieve...">{{ old('description', $course->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Details -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-gear me-2"></i>Course Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level <span class="text-danger">*</span></label>
                        <select class="form-select @error('level') is-invalid @enderror" name="level">
                            <option value="Beginner" {{ old('level', $course->level) == 'Beginner' ? 'selected' : '' }}>🟢 Beginner</option>
                            <option value="Intermediate" {{ old('level', $course->level) == 'Intermediate' ? 'selected' : '' }}>🟡 Intermediate</option>
                            <option value="Advanced" {{ old('level', $course->level) == 'Advanced' ? 'selected' : '' }}>🔴 Advanced</option>
                        </select>
                        @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duration</label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('duration') is-invalid @enderror" name="duration"
                                   value="{{ old('duration', $course->duration) }}" placeholder="120">
                            <span class="input-group-text">minutes</span>
                        </div>
                        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Course Thumbnail</label>
                        <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" name="thumbnail" accept="image/*">
                        @if($course->thumbnail)
                            <small class="text-muted">Current: {{ basename($course->thumbnail) }}</small>
                        @endif
                        @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Enrollments</label>
                        <input type="number" class="form-control @error('enrollments') is-invalid @enderror" name="enrollments"
                               value="{{ old('enrollments', $course->enrollments) }}" min="0" placeholder="0">
                        @error('enrollments')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rating</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-control @error('rating') is-invalid @enderror"
                               name="rating" value="{{ old('rating', $course->rating) }}" placeholder="0.0">
                        @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2"></i>Pricing</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror"
                                   name="price" value="{{ old('price', $course->price) }}" placeholder="99.99">
                        </div>
                        <small class="text-muted">Set to 0 for free courses</small>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Discount Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" class="form-control @error('discount_price') is-invalid @enderror"
                                   name="discount_price" value="{{ old('discount_price', $course->discount_price) }}" placeholder="79.99">
                        </div>
                        <small class="text-muted">Optional promotional pricing</small>
                        @error('discount_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>



        <!-- Publishing Options -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-globe me-2"></i>Publishing Options</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" {{ old('is_published', $course->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold">Course is Published</label>
                            <div class="text-muted small">Course visibility to students</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_premium" value="1" {{ old('is_premium', $course->is_premium) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold">Premium Course</label>
                            <div class="text-muted small">Mark as premium content with special features</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Courses
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('instructor.courses.show', $course->id) }}" class="btn btn-outline-info">
                    <i class="bi bi-eye"></i> Preview
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle"></i> Update Course
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
