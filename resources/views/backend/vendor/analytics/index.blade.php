@extends('backend.vendor.layouts.app')

@section('title', 'Analytics')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Analytics Dashboard</h2>
                        <p class="mb-0 opacity-75">Track your hiring performance and metrics</p>
                    </div>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm bg-white" id="dateRange">
                            <option value="7">Last 7 days</option>
                            <option value="30" selected>Last 30 days</option>
                            <option value="90">Last 90 days</option>
                            <option value="365">Last year</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="bi bi-briefcase fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total_jobs'] }}</h3>
                    <p class="text-muted mb-0">Total Jobs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="bi bi-file-earmark-text fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total_applications'] }}</h3>
                    <p class="text-muted mb-0">Applications</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="bi bi-calendar-event fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total_interviews'] }}</h3>
                    <p class="text-muted mb-0">Interviews</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="bi bi-person-check fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['hired_candidates'] }}</h3>
                    <p class="text-muted mb-0">Hired</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Applications & Interviews Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="trendsChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Application Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Performance -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Top Performing Jobs</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Title</th>
                                    <th>Applications</th>
                                    <th>Status</th>
                                    <th>Posted Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jobPerformance as $job)
                                <tr>
                                    <td>{{ $job->title }}</td>
                                    <td><span class="badge bg-primary">{{ $job->job_applications_count }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $job->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($job->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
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
// Trends Chart
const trendsCtx = document.getElementById('trendsChart').getContext('2d');
new Chart(trendsCtx, {
    type: 'line',
    data: {
        labels: @json($monthlyData['months']),
        datasets: [{
            label: 'Applications',
            data: @json($monthlyData['applications']),
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4
        }, {
            label: 'Interviews',
            data: @json($monthlyData['interviews']),
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255, 193, 7, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Reviewed', 'Shortlisted', 'Interviewed', 'Hired', 'Rejected'],
        datasets: [{
            data: @json(array_values($applicationTrends)),
            backgroundColor: [
                '#6c757d',
                '#0d6efd',
                '#ffc107',
                '#fd7e14',
                '#198754',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush