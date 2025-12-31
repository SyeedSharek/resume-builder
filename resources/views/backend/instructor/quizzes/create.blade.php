@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-plus-circle text-white fs-5"></i>
                    </div>
                </div>
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Create New Quiz</h2>
                    <p class="text-muted mb-0">Create engaging quizzes to test your students' knowledge</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('instructor.quizzes.store') }}" method="POST" id="quiz-form">
        @csrf
        
        <!-- Quiz Information -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Quiz Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                        <select class="form-select @error('course_id') is-invalid @enderror" id="course-select">
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lesson <span class="text-danger">*</span></label>
                        <select class="form-select @error('lesson_id') is-invalid @enderror" name="lesson_id" id="lesson-select">
                            <option value="">Select Lesson</option>
                            @foreach ($lessons as $lesson)
                                <option value="{{ $lesson->id }}" data-course="{{ $lesson->course_id }}" {{ old('lesson_id') == $lesson->id ? 'selected' : '' }}>
                                    {{ $lesson->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('lesson_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Quiz Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                               value="{{ old('title') }}" placeholder="e.g. Chapter 1 Knowledge Check">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                                  rows="4" placeholder="Brief description of what this quiz covers...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('instructor.quizzes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Quizzes
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Create Quiz
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Filter lessons based on selected course
    $('#course-select').on('change', function() {
        const selectedCourse = $(this).val();
        const lessonSelect = $('#lesson-select');
        
        lessonSelect.find('option').each(function() {
            const option = $(this);
            if (option.val() === '') {
                option.show();
                return;
            }
            
            if (selectedCourse === '' || option.data('course') == selectedCourse) {
                option.show();
            } else {
                option.hide();
            }
        });
        
        // Reset lesson selection if current selection is not valid for new course
        const currentLesson = lessonSelect.val();
        if (currentLesson && lessonSelect.find('option[value="' + currentLesson + '"]:visible').length === 0) {
            lessonSelect.val('');
        }
    });
    
    // Trigger course change on page load to filter lessons
    $('#course-select').trigger('change');
});
</script>
@endpush
@endsection