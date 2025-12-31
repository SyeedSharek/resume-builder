@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-warning bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-pencil text-white fs-5"></i>
                    </div>
                </div>
                <div>
                    <h2 class="fw-bold mb-1 text-warning">Edit Quiz</h2>
                    <p class="text-muted mb-0">Update quiz information and settings</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('instructor.quizzes.update', $quiz->id) }}" method="POST" id="quiz-form">
        @csrf
        @method('PUT')
        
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
                                <option value="{{ $course->id }}" {{ (old('course_id', $quiz->lesson->course_id) == $course->id) ? 'selected' : '' }}>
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
                                <option value="{{ $lesson->id }}" data-course="{{ $lesson->course_id }}" {{ (old('lesson_id', $quiz->lesson_id) == $lesson->id) ? 'selected' : '' }}>
                                    {{ $lesson->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('lesson_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Quiz Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" 
                               value="{{ old('title', $quiz->title) }}" placeholder="e.g. Chapter 1 Knowledge Check">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" 
                                  rows="4" placeholder="Brief description of what this quiz covers...">{{ old('description', $quiz->description) }}</textarea>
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
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-check-circle"></i> Update Quiz
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Store the initial lesson selection
    const initialLesson = $('#lesson-select').val();
    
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
        
        // Don't reset lesson selection on initial load if it's valid
        const currentLesson = lessonSelect.val();
        if (currentLesson && lessonSelect.find('option[value="' + currentLesson + '"]:visible').length === 0) {
            // Only reset if this isn't the initial load or if the lesson is truly invalid
            if (currentLesson !== initialLesson) {
                lessonSelect.val('');
            }
        }
    });
    
    // Trigger course change on page load to filter lessons
    $('#course-select').trigger('change');
});
</script>
@endpush
@endsection