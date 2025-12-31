@extends('frontend.layout.app')

@section('title', 'Enrollment Details')

@push('styles')
    <style>
        .enrollment-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .enrollment-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .course-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 2rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
            margin-bottom: 2rem;
        }

        .course-thumb {
            width: 120px;
            height: 90px;
            border-radius: var(--border-radius-sm);
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }

        .progress-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: conic-gradient(var(--success-color) 0deg, var(--success-color) calc(var(--progress) * 3.6deg), var(--border-color) calc(var(--progress) * 3.6deg));
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .progress-circle::before {
            content: '';
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: white;
            position: absolute;
        }

        .progress-text {
            position: relative;
            z-index: 1;
            font-weight: 600;
            color: var(--text-primary);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }

        .status-completed {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }
    </style>
@endpush

@section('content')
    <section class="enrollment-hero">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-5 fw-bold mb-3">Enrollment Details</h1>
                <p class="lead mb-0">Track your learning progress and access course materials</p>
            </div>
        </div>
    </section>

    <section class="enrollment-container">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="enrollment-card">
                        <div class="card-body p-4">
                            <div class="course-header">
                                <div class="course-thumb"
                                    style="width:150px; height:150px; overflow:hidden; border-radius:8px;">
                                    @if ($enrollment->course && $enrollment->course->thumbnail)
                                        <img src="{{ asset($enrollment->course->thumbnail) }}"
                                            alt="{{ $enrollment->course->title ?? 'N/A' }}"
                                            class="w-100 h-100 object-fit-cover rounded">
                                    @else
                                        <div class="bg-light w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-play-circle fs-1 text-primary"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h2 class="mb-2">{{ $enrollment->course->title }}</h2>
                                    <p class="text-muted mb-2">
                                        {{ $enrollment->course->instructor->name ?? 'Unknown Instructor' }}</p>
                                    <p class="mb-3">{{ $enrollment->course->short_description }}</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="status-badge status-{{ $enrollment->status }}">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            Enrolled:
                                            {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y') : $enrollment->created_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="progress-circle" style="--progress: {{ $enrollment->progress_percentage }}">
                                        <div class="progress-text">{{ number_format($enrollment->progress_percentage, 0) }}%
                                        </div>
                                    </div>
                                    <small class="text-muted mt-2 d-block">Progress</small>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-book fs-3 text-primary mb-2"></i>
                                        <div class="fw-bold">{{ $enrollment->course->lessons->count() }}</div>
                                        <small class="text-muted">Lessons</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-clock fs-3 text-warning mb-2"></i>
                                        <div class="fw-bold">{{ $enrollment->course->duration ?? 'N/A' }}</div>
                                        <small class="text-muted">Duration</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-bar-chart fs-3 text-info mb-2"></i>
                                        <div class="fw-bold">{{ ucfirst($enrollment->course->level ?? 'Beginner') }}</div>
                                        <small class="text-muted">Level</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-star fs-3 text-success mb-2"></i>
                                        <div class="fw-bold">{{ number_format($enrollment->course->rating ?? 0, 1) }}</div>
                                        <small class="text-muted">Rating</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                @if ($enrollment->status === 'active')
                                    <a href="{{ route('customer.learning.study', $enrollment->course->id) }}"
                                        class="btn btn-primary">
                                        <i class="bi bi-play-circle me-2"></i>
                                        Continue Learning
                                    </a>
                                @endif

                                <a href="{{ route('customer.courses.show', $enrollment->course->id) }}"
                                    class="btn btn-outline-primary">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Course Details
                                </a>

                                @if ($enrollment->progress_percentage >= 100)
                                    <a href="{{ route('customer.certificates.show', $certificateId) }}"
                                        class="btn btn-success">
                                        <i class="bi bi-award me-2"></i>
                                        View Certificate
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="enrollment-card">
                        <div class="card-body p-4">
                            <h5 class="mb-4">Enrollment Information</h5>

                            <div class="mb-3">
                                <strong>Enrollment ID:</strong><br>
                                <span class="text-muted">#{{ $enrollment->id }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Status:</strong><br>
                                <span class="status-badge status-{{ $enrollment->status }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Enrolled Date:</strong><br>
                                <span
                                    class="text-muted">{{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y g:i A') : $enrollment->created_at->format('M d, Y g:i A') }}</span>
                            </div>

                            @if ($enrollment->completed_at)
                                <div class="mb-3">
                                    <strong>Completed Date:</strong><br>
                                    <span class="text-muted">{{ $enrollment->completed_at->format('M d, Y g:i A') }}</span>
                                </div>
                            @endif

                            <div class="mb-3">
                                <strong>Progress:</strong><br>
                                <div class="progress mt-2">
                                    <div class="progress-bar" role="progressbar"
                                        style="width: {{ $enrollment->progress_percentage }}%"
                                        aria-valuenow="{{ $enrollment->progress_percentage }}" aria-valuemin="0"
                                        aria-valuemax="100">
                                        {{ number_format($enrollment->progress_percentage, 0) }}%
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <strong>Category:</strong><br>
                                <span
                                    class="text-muted">{{ $enrollment->course->courseCategory->name ?? 'Uncategorized' }}</span>
                            </div>

                            @if ($enrollment->status === 'active')
                                <div class="d-grid">
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmUnenroll()">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Unenroll from Course
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="enrollment-card">
                        <div class="card-body p-4">
                            <h6 class="mb-3">Quick Actions</h6>

                            <div class="d-grid gap-2">
                                <a href="{{ route('customer.enrollments.index') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Back to Enrollments
                                </a>

                                <a href="{{ route('customer.learning.my.courses') }}"
                                    class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-book me-2"></i>
                                    My Courses
                                </a>

                                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-house me-2"></i>
                                    Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function confirmUnenroll() {
            if (confirm('Are you sure you want to unenroll from this course? This action cannot be undone.')) {
                fetch('{{ route('customer.enrollments.unenroll', $enrollment->id) }}', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            setTimeout(() => {
                                window.location.href = '{{ route('customer.enrollments.index') }}';
                            }, 1500);
                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Failed to unenroll. Please try again.', 'error');
                    });
            }
        }

        // Simple toast notification function
        function showToast(message, type = 'info') {
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
                document.body.appendChild(toastContainer);
            }

            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' :
                '#3b82f6';
            toast.style.cssText = `
        background: ${bgColor};
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 300px;
        word-wrap: break-word;
    `;
            toast.textContent = message;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
            }, 100);

            setTimeout(() => {
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 4000);
        }
    </script>
@endpush
