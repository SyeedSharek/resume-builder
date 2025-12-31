@extends('backend.instructor.layouts.app')

@section('title', 'Instructor Dashboard')

@section('content')
    <div class="container-fluid py-4">
        <!-- Welcome Header -->
        <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold mb-2">Welcome back,  {{ auth()->user()->name }}! 👋</h1>
                        <p class="mb-0 opacity-75">Here's what's happening with your courses today</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('instructor.courses.create') }}" class="btn btn-light">
                            <i class="bi bi-plus-circle"></i> Create Course
                        </a>
                        <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-light">
                            <i class="bi bi-collection"></i> Manage Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm" style="min-height: 120px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="bi bi-book text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Total Courses</div>
                                <div class="h4 fw-bold mb-0">{{ $totalCourses ?? 0 }}</div>
                                <div class="small text-success"><i class="bi bi-arrow-up"></i> +2 this month</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm" style="min-height: 120px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-gradient rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="bi bi-people text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Total Students</div>
                                <div class="h4 fw-bold mb-0">{{ $totalStudents ?? 0 }}</div>
                                <div class="small text-success"><i class="bi bi-arrow-up"></i> +15 this week</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm" style="min-height: 120px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-gradient rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="bi bi-currency-dollar text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Total Earnings</div>
                                <div class="h4 fw-bold mb-0">${{ number_format($totalEarnings ?? 0, 2) }}</div>
                                <div class="small text-success"><i class="bi bi-arrow-up"></i> +$420 this month</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm" style="min-height: 120px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-gradient rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="bi bi-star text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Average Rating</div>
                                <div class="h4 fw-bold mb-0">{{ number_format($averageRating ?? 0, 1) }}</div>
                                <div class="small text-muted">From {{ $totalReviews ?? 0 }} reviews</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Course Performance -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold"><i class="bi bi-bar-chart me-2"></i>Course Performance</h5>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown">
                                    Last 30 days
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Last 7 days</a></li>
                                    <li><a class="dropdown-item" href="#">Last 30 days</a></li>
                                    <li><a class="dropdown-item" href="#">Last 90 days</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="height: 350px;">
                        <canvas id="coursePerformanceChart"></canvas>
                    </div>
                </div>

                <!-- Recent Courses -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold"><i class="bi bi-collection me-2"></i>Recent Courses</h5>
                            <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-primary btn-sm">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course</th>
                                        <th>Students</th>
                                        <th>Rating</th>
                                        <th>Revenue</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentCourses ?? [] as $course)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($course->thumbnail)
                                                        <img src="{{ asset($course->thumbnail) }}" class="rounded me-2"
                                                            style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="bi bi-book text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-semibold">{{ $course->title }}</div>
                                                        <small
                                                            class="text-muted">{{ $course->category->name ?? 'No Category' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ number_format($course->enrollments) }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-star-fill text-warning me-1"></i>
                                                    {{ number_format($course->rating, 1) }}
                                                </div>
                                            </td>
                                            <td class="fw-semibold">
                                                ${{ number_format($course->price * $course->enrollments, 0) }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $course->is_published ? 'success' : 'secondary' }}">
                                                    {{ $course->is_published ? 'Published' : 'Draft' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('instructor.courses.show', $course->id) }}"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('instructor.courses.edit', $course->id) }}"
                                                        class="btn btn-outline-warning btn-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <i class="bi bi-book fs-1 text-muted d-block mb-2"></i>
                                                <p class="text-muted mb-0">No courses yet. <a
                                                        href="{{ route('instructor.courses.create') }}">Create your first
                                                        course</a></p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Create New Course
                            </a>
                            <a href="{{ route('instructor.chapters.create') }}" class="btn btn-outline-primary">
                                <i class="bi bi-bookmark-plus"></i> Add Chapter
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="bi bi-cash-stack"></i> Request Payout
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="bi bi-graph-up"></i> View Analytics
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Earnings Overview -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-wallet2 me-2"></i>Earnings Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <div class="h5 fw-bold mb-0 text-success">
                                        ${{ number_format($availableEarnings ?? 0, 2) }}</div>
                                    <small class="text-muted">Available</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <div class="h5 fw-bold mb-0 text-warning">
                                        ${{ number_format($pendingEarnings ?? 0, 2) }}
                                    </div>
                                    <small class="text-muted">Pending</small>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3" style="height: 200px;">
                            <canvas id="earningsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-activity me-2"></i>Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="activity-feed">
                            @forelse($recentActivities ?? [] as $activity)
                                <div class="d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;">
                                            <i class="bi bi-{{ $activity['icon'] ?? 'bell' }} text-white small"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fw-semibold small">{{ $activity['title'] ?? 'Activity' }}</div>
                                        <div class="text-muted small">{{ $activity['description'] ?? 'No description' }}
                                        </div>
                                        <div class="text-muted small">{{ $activity['time'] ?? 'Just now' }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3">
                                    <i class="bi bi-bell fs-2 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">No recent activity</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .activity-feed .bg-gradient {
            background: linear-gradient(45deg, var(--bs-primary), var(--bs-info)) !important;
        }

        .card {
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Course Performance Chart
            const courseCtx = document.getElementById('coursePerformanceChart').getContext('2d');
            new Chart(courseCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Enrollments',
                        data: [12, 19, 15, 25, 22, 30],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Revenue ($)',
                        data: [240, 380, 300, 500, 440, 600],
                        borderColor: '#764ba2',
                        backgroundColor: 'rgba(118, 75, 162, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Earnings Chart
            const earnCtx = document.getElementById('earningsChart').getContext('2d');
            new Chart(earnCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Pending', 'Withdrawn'],
                    datasets: [{
                        data: [
                            {{ $availableEarnings ?? 0 }},
                            {{ $pendingEarnings ?? 0 }},
                            {{ $withdrawnEarnings ?? 0 }}
                        ],
                        backgroundColor: ['#28a745', '#ffc107', '#6c757d'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });

        });
    </script>
@endpush
