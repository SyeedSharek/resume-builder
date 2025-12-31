@extends('backend.admin.layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="text-center text-md-start">
            <h1 class="page-title text-white">Analytics Dashboard</h1>
            <p class="page-subtitle text-white">Real-time insights and performance metrics</p>
        </div>
        <div class="d-flex gap-2 half-width mt-4 mt-md-0">
            <button class="btn btn-outline-light" onclick="refreshData()">
                <i class="bi bi-arrow-clockwise me-1 small-text-mobile"></i> Refresh
            </button>
            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle small-text-mobile" type="button"
                    data-bs-toggle="dropdown">
                    <i class="bi bi-calendar me-1"></i> Last 12 Months
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Last 7 Days</a></li>
                    <li><a class="dropdown-item" href="#">Last 30 Days</a></li>
                    <li><a class="dropdown-item active" href="#">Last 12 Months</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Overview Stats -->
<div class="row g-4 mb-4 align-items-stretch">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-gradient">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="stat-value">{{ number_format($analytics['overview']['total_users']) }}</div>
                        <div class="stat-label">Total Users</div>
                        <div
                            class="stat-trend {{ $analytics['overview']['user_growth'] >= 0 ? 'positive' : 'negative' }}">
                            <i class="bi bi-arrow-{{ $analytics['overview']['user_growth'] >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($analytics['overview']['user_growth']) }}% this month
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-gradient">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="stat-value">${{ number_format($analytics['overview']['monthly_revenue'], 2) }}</div>
                        <div class="stat-label">Monthly Revenue</div>
                        <div
                            class="stat-trend {{ $analytics['overview']['revenue_growth'] >= 0 ? 'positive' : 'negative' }}">
                            <i
                                class="bi bi-arrow-{{ $analytics['overview']['revenue_growth'] >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($analytics['overview']['revenue_growth']) }}% vs last month
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-info bg-gradient">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="stat-value">{{ number_format($analytics['overview']['total_resumes']) }}</div>
                        <div class="stat-label">Total Resumes</div>
                        <div class="stat-trend positive">
                            <i class="bi bi-arrow-up"></i>
                            Active platform
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-gradient">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="stat-value">{{ number_format($analytics['job_stats']['total_applications']) }}</div>
                        <div class="stat-label">Job Applications</div>
                        <div class="stat-trend positive">
                            <i class="bi bi-check-circle"></i>
                            {{ $analytics['job_stats']['accepted_applications'] }} accepted
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">User Growth & Revenue Trends</h5>
                    <div class="chart-legend">
                        <span class="legend-item"><span class="legend-color bg-primary"></span> Users</span>
                        <span class="legend-item"><span class="legend-color bg-success"></span> Revenue</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <canvas id="growthChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">User Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="userDistributionChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">Popular Courses</h5>
            </div>
            <div class="card-body">
                @forelse($analytics['popular_courses'] as $course)
                <div class="course-item d-flex align-items-center mb-3">
                    <div class="course-avatar bg-primary bg-gradient rounded" style="min-width: 40px;">
                        <i class="bi bi-book text-white"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="fw-semibold">{{ $course->title }}</div>
                        <small class="text-muted">{{ $course->enrollments_count }} enrollments</small>
                    </div>
                    <div class="progress-container">
                        <div class="progress" style="width: 60px; height: 6px;">
                            <div class="progress-bar bg-primary"
                                style="width: {{ min(100, ($course->enrollments_count / 50) * 100) }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-book display-4 text-muted"></i>
                    <p class="text-muted mt-2">No course data available</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">Recent Activities</h5>
            </div>
            <div class="card-body">
                <div class="activity-feed">
                    @forelse($analytics['recent_activities']->take(6) as $activity)
                    <div class="activity-item d-flex align-items-start mb-3">
                        <div class="activity-icon bg-{{ $activity['color'] }} bg-gradient">
                            <i class="bi {{ $activity['icon'] }} text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <div class="activity-message">{{ $activity['message'] }}</div>
                            <small class="text-muted">{{ $activity['time']->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="bi bi-activity display-4 text-muted"></i>
                        <p class="text-muted mt-2">No recent activities</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Job Application Stats -->
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">Job Application Status</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="stat-box text-center p-3 rounded bg-light">
                            <div class="stat-number text-primary">{{ $analytics['job_stats']['pending_applications'] }}
                            </div>
                            <div class="stat-text">Pending</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box text-center p-3 rounded bg-light">
                            <div class="stat-number text-success">{{ $analytics['job_stats']['accepted_applications'] }}
                            </div>
                            <div class="stat-text">Accepted</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box text-center p-3 rounded bg-light">
                            <div class="stat-number text-danger">{{ $analytics['job_stats']['rejected_applications'] }}
                            </div>
                            <div class="stat-text">Rejected</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-box text-center p-3 rounded bg-light">
                            <div class="stat-number text-info">{{ $analytics['job_stats']['total_applications'] }}</div>
                            <div class="stat-text">Total</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="quick-stat-item d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Active Jobs</span>
                    <span class="fw-semibold">{{ number_format($analytics['overview']['total_jobs']) }}</span>
                </div>
                <div class="quick-stat-item d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Courses</span>
                    <span class="fw-semibold">{{ number_format($analytics['overview']['total_courses']) }}</span>
                </div>
                <div class="quick-stat-item d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Active Enrollments</span>
                    <span class="fw-semibold">{{ number_format($analytics['overview']['active_enrollments']) }}</span>
                </div>
                <div class="quick-stat-item d-flex justify-content-between align-items-center">
                    <span class="text-muted">Total Revenue</span>
                    <span
                        class="fw-semibold text-success">${{ number_format($analytics['overview']['total_revenue'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.stat-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.5rem;
}

.stat-trend {
    font-size: 0.75rem;
    font-weight: 500;
}

.stat-trend.positive {
    color: #10b981;
}

.stat-trend.negative {
    color: #ef4444;
}

.chart-legend {
    display: flex;
    gap: 1rem;
}

.legend-item {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    color: #64748b;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 2px;
    margin-right: 0.5rem;
}

.course-avatar {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.activity-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.activity-message {
    font-size: 0.875rem;
    line-height: 1.4;
    margin-bottom: 0.25rem;
}

.stat-box {
    border: 1px solid #e2e8f0;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-text {
    font-size: 0.875rem;
    color: #64748b;
}

.quick-stat-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.quick-stat-item:last-child {
    border-bottom: none;
}

@media (max-width: 968px) {
    .half-width {
        width: 50% !important;
    }

    .small-text-mobile {
        font-size: 14px;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Growth Chart
const growthCtx = document.getElementById('growthChart').getContext('2d');
new Chart(growthCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['user_growth']['months'] ?? []),
        datasets: [{
            label: 'New Users',
            data: @json($analytics['user_growth']['counts'] ?? []),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y'
        }, {
            label: 'Revenue ($)',
            data: @json($analytics['revenue_data']['revenue'] ?? []),
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                grid: {
                    color: '#f1f5f9'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                },
            },
            x: {
                grid: {
                    color: '#f1f5f9'
                }
            }
        }
    }
});

// User Distribution Chart
const distributionCtx = document.getElementById('userDistributionChart').getContext('2d');
const userDistribution = @json($analytics['user_distribution']);
new Chart(distributionCtx, {
    type: 'doughnut',
    data: {
        labels: userDistribution.map(item => item.role),
        datasets: [{
            data: userDistribution.map(item => item.count),
            backgroundColor: [
                '#6366f1',
                '#10b981',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
            ],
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

function refreshData() {
    location.reload();
}

// Auto refresh every 5 minutes
setInterval(refreshData, 300000);
</script>
@endpush