@extends('backend.instructor.layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-bar-chart text-primary me-2"></i>Analytics Dashboard
                    </h1>
                    <p class="text-muted mb-0">Comprehensive insights into your teaching performance</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Courses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCourses }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-book-fill fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalStudents }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people-fill fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($totalRevenue, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-coin fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Rating</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($avgRating, 1) }}/5</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-star-fill fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Monthly Enrollments Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Enrollments ({{ date('Y') }})</h6>
                </div>
                <div class="card-body">
                    <canvas id="enrollmentsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Course Performance -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Performing Courses</h6>
                </div>
                <div class="card-body">
                    @forelse($courseStats as $course)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small font-weight-bold">{{ Str::limit($course->title, 30) }}</span>
                                <span class="small">{{ $course->enrollments_count }} students</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     style="width: {{ $totalStudents > 0 ? ($course->enrollments_count / $totalStudents) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No course data available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analytics -->
    <div class="row mb-4">
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Content Analytics</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <h4 class="text-primary mb-0" id="assignmentsCount">0</h4>
                            <small class="text-muted">Assignments</small>
                        </div>
                        <div class="col-6 mb-3">
                            <h4 class="text-success mb-0" id="quizzesCount">0</h4>
                            <small class="text-muted">Quizzes</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning mb-0" id="certificatesCount">0</h4>
                            <small class="text-muted">Certificates Issued</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info mb-0" id="discussionsCount">0</h4>
                            <small class="text-muted">Discussions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Create New Course
                        </a>
                        <a href="{{ route('instructor.assignments.create') }}" class="btn btn-success">
                            <i class="bi bi-file-earmark-plus me-1"></i>Add Assignment
                        </a>
                        <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-warning">
                            <i class="bi bi-question-circle me-1"></i>Create Quiz
                        </a>
                        <a href="{{ route('instructor.students.index') }}" class="btn btn-info">
                            <i class="bi bi-people me-1"></i>View Students
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Performance Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="border-right pb-3">
                                <h3 class="text-primary">{{ $totalCourses }}</h3>
                                <p class="text-muted mb-0">Active Courses</p>
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i>
                                    Growing your course portfolio
                                </small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border-right pb-3">
                                <h3 class="text-success">{{ $totalStudents }}</h3>
                                <p class="text-muted mb-0">Students Reached</p>
                                <small class="text-info">
                                    <i class="bi bi-people"></i>
                                    Building your community
                                </small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="pb-3">
                                <h3 class="text-warning">{{ number_format($avgRating, 1) }}</h3>
                                <p class="text-muted mb-0">Average Rating</p>
                                <small class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    Excellent feedback
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Load additional analytics data
    loadAnalyticsData();
    
    // Initialize monthly enrollments chart
    initEnrollmentsChart();
});

function loadAnalyticsData() {
    $.get('{{ route("instructor.analytics.data") }}', function(data) {
        $('#assignmentsCount').text(data.assignments);
        $('#quizzesCount').text(data.quizzes);
        $('#certificatesCount').text(data.certificates);
        $('#discussionsCount').text(data.discussions);
    });
}

function initEnrollmentsChart() {
    const ctx = document.getElementById('enrollmentsChart').getContext('2d');
    const monthlyData = @json($monthlyEnrollments);
    
    // Create array for all 12 months
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const data = new Array(12).fill(0);
    
    // Fill in actual data
    monthlyData.forEach(item => {
        data[item.month - 1] = item.count;
    });
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Enrollments',
                data: data,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}
</script>
@endpush