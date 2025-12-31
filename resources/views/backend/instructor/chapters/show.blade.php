@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-info bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                            <i class="bi bi-bookmark text-white fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">{{ $chapter->title }}</h2>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $chapter->is_published ? 'success' : 'secondary' }}">{{ $chapter->is_published ? 'Published' : 'Draft' }}</span>
                            <span class="text-muted">Chapter {{ $chapter->order }}</span>
                            <span class="text-muted">{{ $chapter->course->title ?? 'No Course' }}</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.chapters.edit', $chapter->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="{{ route('instructor.chapters.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Chapter Content -->
        <div class="col-lg-8">
            <!-- Course Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-book me-2"></i>Course Information</h5>
                </div>
                <div class="card-body">
                    @if($chapter->course)
                        <div class="d-flex align-items-center">
                            @if($chapter->course->thumbnail)
                                <img src="{{ asset($chapter->course->thumbnail) }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="Course thumbnail">
                            @else
                                <div class="bg-primary bg-gradient rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="bi bi-book text-white"></i>
                                </div>
                            @endif
                            <div>
                                <h6 class="fw-bold mb-1">{{ $chapter->course->title }}</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark">{{ $chapter->course->category->name ?? 'No Category' }}</span>
                                    <span class="badge bg-light text-dark">{{ $chapter->course->level }}</span>
                                    <span class="text-muted small">${{ number_format($chapter->course->price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="bi bi-exclamation-triangle fs-2 d-block mb-2"></i>
                            <p class="mb-0">No course associated with this chapter</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chapter Description -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-file-text me-2"></i>Chapter Description</h5>
                </div>
                <div class="card-body">
                    @if($chapter->description)
                        <div class="chapter-description">
                            {!! nl2br(e($chapter->description)) !!}
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-file-text fs-2 d-block mb-2"></i>
                            <p class="mb-0">No description provided for this chapter</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chapter Lessons (Future Feature) -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-play-circle me-2"></i>Chapter Lessons</h5>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus"></i> Add Lesson
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-play-circle fs-2 d-block mb-2"></i>
                        <h6>No Lessons Yet</h6>
                        <p class="mb-0">Start adding lessons to build your chapter content</p>
                        <button class="btn btn-primary btn-sm mt-2">
                            <i class="bi bi-plus-circle"></i> Create First Lesson
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Chapter Details -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Chapter Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-list-ol me-2 text-primary"></i>
                                <div>
                                    <small class="text-muted d-block">Chapter Order</small>
                                    <span class="fw-semibold">{{ $chapter->order }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-{{ $chapter->is_published ? 'eye' : 'eye-slash' }} me-2 text-{{ $chapter->is_published ? 'success' : 'secondary' }}"></i>
                                <div>
                                    <small class="text-muted d-block">Status</small>
                                    <span class="fw-semibold">{{ $chapter->is_published ? 'Published' : 'Draft' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar me-2 text-info"></i>
                                <div>
                                    <small class="text-muted d-block">Created</small>
                                    <span class="fw-semibold">{{ $chapter->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history me-2 text-warning"></i>
                                <div>
                                    <small class="text-muted d-block">Last Updated</small>
                                    <span class="fw-semibold">{{ $chapter->updated_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Author Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-person me-2"></i>Author Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-plus me-2 text-success"></i>
                                <div>
                                    <small class="text-muted d-block">Created By</small>
                                    <span class="fw-semibold">{{ $chapter->creator->name ?? 'Unknown' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-pencil me-2 text-warning"></i>
                                <div>
                                    <small class="text-muted d-block">Last Updated By</small>
                                    <span class="fw-semibold">{{ $chapter->updater->name ?? 'Unknown' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('instructor.chapters.edit', $chapter->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit Chapter
                        </a>
                        @if($chapter->is_published)
                            <button class="btn btn-outline-secondary" onclick="togglePublish(false)">
                                <i class="bi bi-eye-slash"></i> Unpublish
                            </button>
                        @else
                            <button class="btn btn-outline-success" onclick="togglePublish(true)">
                                <i class="bi bi-eye"></i> Publish
                            </button>
                        @endif
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle"></i> Add Lesson
                        </button>
                        <hr>
                        <button class="btn btn-outline-danger" onclick="deleteChapter()">
                            <i class="bi bi-trash"></i> Delete Chapter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePublish(publish) {
    if(confirm(`Are you sure you want to ${publish ? 'publish' : 'unpublish'} this chapter?`)) {
        // Add AJAX call to toggle publish status
        console.log('Toggle publish:', publish);
    }
}

function deleteChapter() {
    if(confirm('Are you sure you want to delete this chapter?\n\nThis action cannot be undone and will remove all associated lessons.')) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('instructor.chapters.destroy', $chapter->id) }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection