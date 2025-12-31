@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        @if($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" class="rounded" style="width: 64px; height: 64px; object-fit: cover;" alt="Course thumbnail">
                        @else
                            <div class="bg-info bg-gradient rounded d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                <i class="bi bi-book text-white fs-4"></i>
                            </div>
                        @endif
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">{{ $course->title }}</h2>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $course->is_published ? 'success' : 'secondary' }}">{{ $course->is_published ? 'Published' : 'Draft' }}</span>
                            @if($course->is_premium)
                                <span class="badge bg-warning">Premium</span>
                            @endif
                            <span class="text-muted">{{ $course->category->name ?? 'No Category' }}</span>
                            <span class="text-muted">{{ $course->level }}</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Course Information -->
        <div class="col-lg-8">
            <!-- Description -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-file-text me-2"></i>Course Description</h5>
                </div>
                <div class="card-body">
                    @if($course->short_description)
                        <div class="alert alert-light border-start border-primary border-4">
                            <strong>Overview:</strong> {{ $course->short_description }}
                        </div>
                    @endif
                    <div class="course-description">
                        {!! nl2br(e($course->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Course Details -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Course Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-tag me-2 text-primary"></i>
                                <div>
                                    <small class="text-muted d-block">Category</small>
                                    <span class="fw-semibold">{{ $course->category->name ?? 'No Category' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-speedometer2 me-2 text-success"></i>
                                <div>
                                    <small class="text-muted d-block">Level</small>
                                    <span class="fw-semibold">{{ $course->level }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock me-2 text-warning"></i>
                                <div>
                                    <small class="text-muted d-block">Duration</small>
                                    <span class="fw-semibold">{{ $course->duration ? $course->duration . ' minutes' : 'Not specified' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar me-2 text-info"></i>
                                <div>
                                    <small class="text-muted d-block">Created</small>
                                    <span class="fw-semibold">{{ $course->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Pricing -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2"></i>Pricing</h5>
                </div>
                <div class="card-body text-center">
                    @if($course->price == 0)
                        <h2 class="text-success fw-bold mb-0">FREE</h2>
                    @else
                        @if($course->discount_price)
                            <div class="mb-2">
                                <span class="text-muted text-decoration-line-through fs-5">${{ number_format($course->price, 2) }}</span>
                            </div>
                            <h2 class="text-primary fw-bold mb-0">${{ number_format($course->discount_price, 2) }}</h2>
                            <small class="text-success">{{ round((($course->price - $course->discount_price) / $course->price) * 100) }}% OFF</small>
                        @else
                            <h2 class="text-primary fw-bold mb-0">${{ number_format($course->price, 2) }}</h2>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-bar-chart me-2"></i>Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <i class="bi bi-eye fs-3 text-primary d-block mb-2"></i>
                                <h4 class="fw-bold mb-0">{{ number_format($course->views) }}</h4>
                                <small class="text-muted">Views</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <i class="bi bi-people fs-3 text-success d-block mb-2"></i>
                                <h4 class="fw-bold mb-0">{{ number_format($course->enrollments) }}</h4>
                                <small class="text-muted">Enrollments</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $course->rating ? '-fill text-warning' : ' text-muted' }}"></i>
                                    @endfor
                                </div>
                                <h4 class="fw-bold mb-0">{{ number_format($course->rating, 1) }}</h4>
                                <small class="text-muted">Average Rating</small>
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
                        <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i> Edit Course
                        </a>
                        @if($course->is_published)
                            <button class="btn btn-outline-secondary" onclick="togglePublish(false)">
                                <i class="bi bi-eye-slash"></i> Unpublish
                            </button>
                        @else
                            <button class="btn btn-outline-success" onclick="togglePublish(true)">
                                <i class="bi bi-eye"></i> Publish
                            </button>
                        @endif
                        <button class="btn btn-outline-danger" onclick="deleteCourse()">
                            <i class="bi bi-trash"></i> Delete Course
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
function togglePublish(publish) {
    if(confirm(`Are you sure you want to ${publish ? 'publish' : 'unpublish'} this course?`)) {
        $.ajax({
            url: '{{ route('instructor.courses.toggle-publish', $course->id) }}',
            type: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    }
}

function deleteCourse() {
    if(confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
        $.ajax({
            url: '{{ route('instructor.courses.destroy', $course->id) }}',
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = '{{ route('instructor.courses.index') }}';
                }
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    }
}
</script>
@endpush
@endsection