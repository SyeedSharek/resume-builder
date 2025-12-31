@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Page Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="fw-bold mb-1 text-primary">{{ $lesson->title }}</h2>
                            <p class="text-muted mb-0">Lesson Details</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('instructor.lessons.edit', $lesson) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="{{ route('instructor.lessons.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Lessons
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted">Course</label>
                                    <p class="mb-0">{{ $lesson->course->title ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted">Chapter</label>
                                    <p class="mb-0">{{ $lesson->chapter->title ?? 'No Chapter' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-muted">Order</label>
                                    <p class="mb-0">{{ $lesson->order }}</p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-muted">Status</label>
                                    <p class="mb-0">
                                        @if($lesson->is_published)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-muted">Access Type</label>
                                    <p class="mb-0">
                                        @if($lesson->is_free)
                                            <span class="badge bg-info">Free</span>
                                        @else
                                            <span class="badge bg-warning">Premium</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($lesson->description)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Description</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $lesson->description }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Content -->
                    @if($lesson->content)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Lesson Content</h5>
                        </div>
                        <div class="card-body">
                            <div class="lesson-content">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Video -->
                    @if($lesson->video_url)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Video Content</h5>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p class="mb-1 fw-semibold">Video URL:</p>
                                    <a href="{{ $lesson->video_url }}" target="_blank" class="text-primary">
                                        {{ $lesson->video_url }}
                                    </a>
                                </div>
                                @if($lesson->video_duration)
                                <div class="col-md-4">
                                    <p class="mb-1 fw-semibold">Duration:</p>
                                    <span class="badge bg-light text-dark">{{ $lesson->video_duration }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Metadata -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Metadata</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Slug</label>
                                <p class="mb-0 font-monospace">{{ $lesson->slug }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Created</label>
                                <p class="mb-0">{{ $lesson->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Last Updated</label>
                                <p class="mb-0">{{ $lesson->updated_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            @if($lesson->creator)
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Created By</label>
                                <p class="mb-0">{{ $lesson->creator->name }}</p>
                            </div>
                            @endif
                            @if($lesson->updater && $lesson->updater->id !== $lesson->creator?->id)
                            <div class="mb-0">
                                <label class="form-label fw-semibold text-muted">Updated By</label>
                                <p class="mb-0">{{ $lesson->updater->name }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold">Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('instructor.lessons.edit', $lesson) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i> Edit Lesson
                                </a>
                                <form action="{{ route('instructor.lessons.destroy', $lesson) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger w-100 delete-btn" 
                                            data-lesson-name="{{ $lesson->title }}">
                                        <i class="bi bi-trash"></i> Delete Lesson
                                    </button>
                                </form>
                                <hr>
                                <a href="{{ route('instructor.lessons.create') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-plus-circle"></i> Create New Lesson
                                </a>
                                <a href="{{ route('instructor.lessons.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-list"></i> All Lessons
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.lesson-content {
    line-height: 1.6;
    font-size: 1rem;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Delete confirmation
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const lessonName = $(this).data('lesson-name');
        
        if (confirm(`Are you sure you want to delete "${lessonName}"?\n\nThis action cannot be undone.`)) {
            form.submit();
        }
    });
});
</script>
@endpush