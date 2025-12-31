@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-bookmark-plus text-white fs-5"></i>
                    </div>
                </div>
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Create New Chapter</h2>
                    <p class="text-muted mb-0">Organize your course content into structured chapters</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('instructor.chapters.store') }}" method="POST" id="chapter-form">
        @csrf
        
        <!-- Chapter Information -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Chapter Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Select Course <span class="text-danger">*</span></label>
                        <select class="form-select @error('course_id') is-invalid @enderror" name="course_id" id="course_id">
                            <option value="">Choose a course...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}
                                        data-category="{{ $course->category->name ?? 'No Category' }}"
                                        data-level="{{ $course->level }}">
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        <div id="course-info" class="mt-2 text-muted small" style="display: none;">
                            <i class="bi bi-info-circle"></i> <span id="course-details"></span>
                        </div>
                        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Chapter Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                               value="{{ old('title') }}" placeholder="e.g. Getting Started with Laravel">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Chapter Order</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-list-ol"></i></span>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" name="order" 
                                   value="{{ old('order', 1) }}" min="1" placeholder="1">
                        </div>
                        <small class="text-muted">Display order in the course</small>
                        @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Chapter Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                                  rows="4" placeholder="Brief overview of what this chapter covers...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold">Publish Chapter Immediately</label>
                    <div class="text-muted small">Chapter will be visible to enrolled students</div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('instructor.chapters.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Chapters
            </a>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" id="save-draft">
                    <i class="bi bi-file-earmark"></i> Save as Draft
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Create Chapter
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Show course info when selected
    $('#course_id').on('change', function() {
        const selected = $(this).find(':selected');
        if (selected.val()) {
            const category = selected.data('category');
            const level = selected.data('level');
            $('#course-details').text(`${category} • ${level} Level`);
            $('#course-info').show();
        } else {
            $('#course-info').hide();
        }
    });

    // Save as draft
    $('#save-draft').on('click', function() {
        $('input[name="is_published"]').prop('checked', false);
        $('#chapter-form').submit();
    });
});
</script>
@endpush
@endsection