@extends('frontend.layout.app')

@section('title', 'My Enrollments')

@push('styles')
    <style>
        .enrollments-hero {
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
            transition: var(--transition);
            overflow: hidden;
        }

        .enrollment-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .course-thumbnail {
            width: 80px;
            height: 60px;
            border-radius: var(--border-radius-sm);
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .progress-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: conic-gradient(var(--primary-color) 0deg, var(--border-color) 0deg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .progress-circle::before {
            content: '';
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            position: absolute;
        }

        .progress-text {
            position: relative;
            z-index: 1;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .enrollments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .enrollments-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="enrollments-hero">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-5 fw-bold mb-3">My Enrollments</h1>
                <p class="lead mb-0">Track your learning progress and manage courses</p>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-icon bg-primary">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ $totalEnrollments }}</div>
                                <div class="stat-label">Total Courses</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-icon bg-info">
                                <i class="bi bi-play-circle"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ $activeEnrollments }}</div>
                                <div class="stat-label">Active</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-icon bg-success">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ $completedEnrollments }}</div>
                                <div class="stat-label">Completed</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-icon bg-warning">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ number_format($avgProgress, 1) }}%</div>
                                <div class="stat-label">Avg Progress</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="filters-section">
        <div class="container">
            <div class="filter-card">
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Search Courses</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" id="searchInput"
                                    placeholder="Search by course title...">
                            </div>
                            <div class="search-results" id="searchResults"></div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Sort By</label>
                            <select class="form-select" id="sortFilter">
                                <option value="latest">Latest First</option>
                                <option value="oldest">Oldest First</option>
                                <option value="progress">By Progress</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary" id="applyFilters">
                                    <i class="bi bi-funnel me-1"></i>Apply Filters
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                                    <i class="bi bi-x-lg me-1"></i>Clear
                                </button>
                                <button type="button" class="btn btn-outline-success" id="exportData">
                                    <i class="bi bi-download me-1"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="enrollments-container">
        <div class="container">
            @if ($enrollments->count() > 0)
                <div class="enrollments-grid">
                    @foreach ($enrollments as $enrollment)
                        <div class="enrollment-card fade-in-up">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="course-thumbnail position-relative"
                                        style="width: 100px; height: 100px; overflow: hidden; border-radius: 8px;">
                                        @if ($enrollment->course && $enrollment->course->thumbnail)
                                            <img src="{{ asset($enrollment->course->thumbnail) }}"
                                                alt="{{ $enrollment->course->title ?? 'N/A' }}"
                                                class="img-fluid w-100 h-100 object-fit-cover rounded">
                                        @else
                                            <div
                                                class="bg-light w-100 h-100 d-flex align-items-center justify-content-center">
                                                <i class="bi bi-play-btn fs-2 text-primary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="card-title mb-2">
                                            <a href="{{ route('customer.enrollments.show', $enrollment->id) }}"
                                                class="text-decoration-none">
                                                {{ $enrollment->course->title ?? 'N/A' }}
                                            </a>
                                        </h5>
                                        <p class="text-muted small mb-2">
                                            <i class="bi bi-person me-1"></i>
                                            Instructor
                                        </p>
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <span class="badge status-{{ $enrollment->status }}">
                                                {{ ucfirst($enrollment->status) }}
                                            </span>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $enrollment->enrolled_at->format('M d, Y') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="progress-circle"
                                        style="background: conic-gradient(var(--primary-color) {{ $enrollment->progress_percentage * 3.6 }}deg, var(--border-color) 0deg);">
                                        <div class="progress-text">
                                            {{ number_format($enrollment->progress_percentage, 0) }}%</div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ route('customer.enrollments.show', $enrollment->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>View Details
                                    </a>
                                    @if ($enrollment->status === 'active')
                                        <a href="#" class="btn btn-primary btn-sm">
                                            <i class="bi bi-play me-1"></i>Continue Learning
                                        </a>
                                    @endif
                                    @if ($enrollment->status !== 'completed')
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            onclick="unenrollCourse({{ $enrollment->id }})">
                                            <i class="bi bi-x-circle me-1"></i>Unenroll
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $enrollments->appends(request()->query())->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h6>No Enrollments Found</h6>
                    <p>You haven't enrolled in any courses yet. Start learning today!</p>
                    <a href="{{ route('customer.courses.index') }}" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Browse Courses
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.unenrollCourse = function(enrollmentId) {
            if (window.customerDashboard) {
                window.customerDashboard.confirmDelete('enrollment');

                setTimeout(() => {
                    fetch(`/customer/enrollments/${enrollmentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (window.customerDashboard) {
                                window.customerDashboard.showToast(data.message ||
                                    'Successfully unenrolled from course!', 'success');
                            }
                            setTimeout(() => window.location.reload(), 1500);
                        })
                        .catch(error => {
                            if (window.customerDashboard) {
                                window.customerDashboard.showToast('Failed to unenroll. Please try again.',
                                    'error');
                            }
                        });
                }, 1000);
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in-up');
                }, index * 100);
            });

            document.querySelectorAll('.enrollment-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in-up');
                }, 200 + (index * 50));
            });
        });
    </script>
@endpush
