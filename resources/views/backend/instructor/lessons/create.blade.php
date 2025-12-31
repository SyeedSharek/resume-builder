@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="fw-bold mb-1 text-primary">Create New Lesson</h2>
                            <p class="text-muted mb-0">Add a new lesson to your course</p>
                        </div>
                        <a href="{{ route('instructor.lessons.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Lessons
                        </a>
                    </div>
                </div>
            </div>

            <!-- Create Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">Lesson Information</h5>
                </div>
                <div class="card-body">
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
                    
                    <form action="{{ route('instructor.lessons.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="course_id" class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                                <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                    <option value="">Select Course</option>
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

                            <div class="col-md-6">
                                <label for="chapter_id" class="form-label fw-semibold">Chapter</label>
                                <select name="chapter_id" id="chapter_id" class="form-select @error('chapter_id') is-invalid @enderror">
                                    <option value="">Select Chapter (Optional)</option>
                                    @foreach($chapters as $chapter)
                                        <option value="{{ $chapter->id }}" data-course="{{ $chapter->course_id }}" {{ old('chapter_id') == $chapter->id ? 'selected' : '' }}>
                                            {{ $chapter->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('chapter_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">Lesson Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" placeholder="Enter lesson title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Brief description of the lesson">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="content" class="form-label fw-semibold">Lesson Content</label>
                                <textarea name="content" id="content" rows="8" class="form-control @error('content') is-invalid @enderror" 
                                          placeholder="Detailed lesson content">{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="video_url" class="form-label fw-semibold">Video URL</label>
                                <input type="url" name="video_url" id="video_url" class="form-control @error('video_url') is-invalid @enderror" 
                                       value="{{ old('video_url') }}" placeholder="https://youtube.com/watch?v=...">
                                @error('video_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="video_duration" class="form-label fw-semibold">Video Duration</label>
                                <input type="text" name="video_duration" id="video_duration" class="form-control @error('video_duration') is-invalid @enderror" 
                                       value="{{ old('video_duration') }}" placeholder="e.g., 15:30">
                                @error('video_duration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="attachments" class="form-label fw-semibold">Attachments</label>
                                <input type="file" name="attachments[]" id="attachments" class="form-control @error('attachments') is-invalid @enderror" 
                                       multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.txt">
                                <div class="form-text">Upload lesson materials (PDF, DOC, PPT, ZIP, etc.)</div>
                                @error('attachments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="order" class="form-label fw-semibold">Order</label>
                                <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" 
                                       value="{{ old('order') }}" min="1" placeholder="Lesson order">
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" id="is_published" 
                                           {{ old('is_published') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_published">
                                        Published
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Access Type</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_free" id="is_free" 
                                           {{ old('is_free') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_free">
                                        Free Lesson
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('instructor.lessons.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Create Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Filter chapters based on selected course
    $('#course_id').on('change', function() {
        const selectedCourse = $(this).val();
        const chapterSelect = $('#chapter_id');
        
        chapterSelect.find('option:not(:first)').hide();
        
        if (selectedCourse) {
            chapterSelect.find(`option[data-course="${selectedCourse}"]`).show();
        }
        
        chapterSelect.val('');
    });
    
    // Trigger on page load if course is pre-selected
    if ($('#course_id').val()) {
        $('#course_id').trigger('change');
    }
});
</script>
@endpush