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
                            <h2 class="fw-bold mb-1 text-primary">Create Assignment</h2>
                            <p class="text-muted mb-0">Add a new assignment to your course</p>
                        </div>
                        <a href="{{ route('instructor.assignments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Assignments
                        </a>
                    </div>
                </div>
            </div>

            <!-- Create Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">Assignment Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('instructor.assignments.store') }}" method="POST">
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
                                <label for="lesson_id" class="form-label fw-semibold">Lesson (Optional)</label>
                                <select name="lesson_id" id="lesson_id" class="form-select @error('lesson_id') is-invalid @enderror">
                                    <option value="">Course Level Assignment</option>
                                    @foreach($lessons as $lesson)
                                        <option value="{{ $lesson->id }}" data-course="{{ $lesson->course_id }}" {{ old('lesson_id') == $lesson->id ? 'selected' : '' }}>
                                            {{ $lesson->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lesson_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">Assignment Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" placeholder="Enter assignment title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Describe what students need to do" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="instructions" class="form-label fw-semibold">Instructions</label>
                                <textarea name="instructions" id="instructions" rows="3" class="form-control @error('instructions') is-invalid @enderror" 
                                          placeholder="Detailed instructions for completing the assignment">{{ old('instructions') }}</textarea>
                                @error('instructions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="max_score" class="form-label fw-semibold">Maximum Score <span class="text-danger">*</span></label>
                                <input type="number" name="max_score" id="max_score" class="form-control @error('max_score') is-invalid @enderror" 
                                       value="{{ old('max_score', 100) }}" min="1" max="1000" required>
                                @error('max_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="due_date" class="form-label fw-semibold">Due Date</label>
                                <input type="datetime-local" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                       value="{{ old('due_date') }}">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" id="is_published" 
                                           {{ old('is_published') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_published">
                                        Publish Assignment
                                    </label>
                                    <div class="form-text">Students can only see published assignments</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('instructor.assignments.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Create Assignment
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
    // Filter lessons based on selected course
    $('#course_id').on('change', function() {
        const selectedCourse = $(this).val();
        const lessonSelect = $('#lesson_id');
        
        lessonSelect.find('option:not(:first)').hide();
        
        if (selectedCourse) {
            lessonSelect.find(`option[data-course="${selectedCourse}"]`).show();
        }
        
        lessonSelect.val('');
    });
    
    // Trigger on page load if course is pre-selected
    if ($('#course_id').val()) {
        $('#course_id').trigger('change');
    }
});
</script>
@endpush