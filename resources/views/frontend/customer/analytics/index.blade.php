@extends('frontend.layout.app')

@section('title', 'Analytics Dashboard')

@push('styles')
<style>
:root {
    --primary-color: #3b82f6;
    --primary-dark: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
    --border-radius: 8px;
}

.analytics-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
}

.analytics-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.period-selector {
    background: var(--light-bg);
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.period-tabs {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    flex-wrap: wrap;
}

.period-tab {
    padding: 0.5rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 50px;
    background: white;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
}

.period-tab:hover,
.period-tab.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    text-decoration: none;
}

.stats-section {
    padding: 2rem 0;
    background: white;
}

.stat-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    text-align: center;
    transition: var(--transition);
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: var(--light-bg);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: var(--primary-color);
    font-size: 1.5rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.stat-change {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
}

.stat-change.positive {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.stat-change.negative {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-color);
}

.charts-section {
    padding: 2rem 0;
    background: var(--light-bg);
}

.chart-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.chart-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.chart-container {
    position: relative;
    height: 300px;
}

.activity-section {
    padding: 2rem 0;
    background: white;
}

.activity-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--shadow);
}

.activity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.activity-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-color);
    transition: var(--transition);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:hover {
    background: var(--light-bg);
    margin: 0 -1rem;
    padding: 1rem;
    border-radius: var(--border-radius);
}

.activity-icon {
    width: 40px;
    height: 40px;
    background: var(--light-bg);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    margin-right: 1rem;
    flex-shrink: 0;
}

.activity-details {
    flex: 1;
}

.activity-name {
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.activity-meta {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.activity-value {
    color: var(--success-color);
    font-weight: 600;
    font-size: 1rem;
}

.status-distribution {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 1rem;
}

.status-item {
    flex: 1;
    min-width: 120px;
    text-align: center;
    padding: 1rem;
    background: var(--light-bg);
    border-radius: var(--border-radius);
}

.status-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.status-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.export-section {
    padding: 2rem 0;
    background: var(--light-bg);
    text-align: center;
}

.export-btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 500;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.export-btn:hover {
    background: var(--primary-dark);
    color: white;
    text-decoration: none;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .analytics-hero {
        padding: 2rem 0;
    }
    
    .period-tabs {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }
    
    .chart-container {
        height: 250px;
    }
    
    .status-distribution {
        flex-direction: column;
    }
    
    .activity-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .activity-icon {
        margin-right: 0;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="analytics-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">Analytics Dashboard</h1>
            <p class="lead mb-0">Track your progress and performance across all activities</p>
        </div>
    </div>
</section>

<!-- Period Selector -->
<section class="period-selector">
    <div class="container">
        <div class="period-tabs">
            <a href="?period=7days" class="period-tab {{ $period == '7days' ? 'active' : '' }}">Last 7 Days</a>
            <a href="?period=30days" class="period-tab {{ $period == '30days' ? 'active' : '' }}">Last 30 Days</a>
            <a href="?period=90days" class="period-tab {{ $period == '90days' ? 'active' : '' }}">Last 90 Days</a>
            <a href="?period=1year" class="period-tab {{ $period == '1year' ? 'active' : '' }}">Last Year</a>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-bag"></i>
                    </div>
                    <div class="stat-number">{{ number_format($totalOrders) }}</div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +12%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="stat-number">${{ number_format($totalSpent, 0) }}</div>
                    <div class="stat-label">Total Spent</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +8%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <div class="stat-number">{{ number_format($totalApplications) }}</div>
                    <div class="stat-label">Job Applications</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +15%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="stat-number">{{ number_format($coursesEnrolled) }}</div>
                    <div class="stat-label">Courses Enrolled</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +5%
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <div class="stat-number">{{ number_format($resumeViews) }}</div>
                    <div class="stat-label">Resume Views</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +22%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-download"></i>
                    </div>
                    <div class="stat-number">{{ number_format($resumeDownloads) }}</div>
                    <div class="stat-label">Resume Downloads</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +18%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-bookmark"></i>
                    </div>
                    <div class="stat-number">{{ number_format($savedJobs) }}</div>
                    <div class="stat-label">Saved Jobs</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +10%
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-award"></i>
                    </div>
                    <div class="stat-number">{{ number_format($certificatesEarned) }}</div>
                    <div class="stat-label">Certificates Earned</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +25%
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Charts Section -->
<section class="charts-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Monthly Orders</h3>
                        <div class="chart-controls">
                            <select class="form-select form-select-sm">
                                <option>Orders</option>
                                <option>Revenue</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Job Applications</h3>
                        <div class="chart-controls">
                            <select class="form-select form-select-sm">
                                <option>Applications</option>
                                <option>Success Rate</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="applicationsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Application Status Distribution</h3>
                    </div>
                    <div class="status-distribution">
                        @foreach(['applied' => 'Applied', 'interviewed' => 'Interviewed', 'rejected' => 'Rejected', 'offer' => 'Offered'] as $status => $label)
                            <div class="status-item">
                                <div class="status-count">{{ $jobApplicationsByStatus[$status] ?? 0 }}</div>
                                <div class="status-label">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Activity Section -->
<section class="activity-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="activity-card">
                    <div class="activity-header">
                        <h3 class="activity-title">Recent Orders</h3>
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    @if($recentOrders->count() > 0)
                        @foreach($recentOrders as $order)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="bi bi-bag"></i>
                                </div>
                                <div class="activity-details">
                                    <div class="activity-name">Order #{{ $order->order_number ?? $order->id }}</div>
                                    <div class="activity-meta">{{ $order->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="activity-value">${{ number_format($order->total_amount, 2) }}</div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-bag fs-1 opacity-50"></i>
                            <p class="mt-2">No recent orders</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="activity-card">
                    <div class="activity-header">
                        <h3 class="activity-title">Recent Applications</h3>
                        <a href="{{ route('customer.applications.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    @if($recentApplications->count() > 0)
                        @foreach($recentApplications as $application)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <div class="activity-details">
                                    <div class="activity-name">{{ $application->job->title ?? 'Job Application' }}</div>
                                    <div class="activity-meta">{{ $application->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="activity-value">
                                    <span class="badge bg-{{ $application->status === 'applied' ? 'primary' : ($application->status === 'interviewed' ? 'success' : 'secondary') }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-briefcase fs-1 opacity-50"></i>
                            <p class="mt-2">No recent applications</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Export Section -->
<section class="export-section">
    <div class="container">
        <h3 class="mb-3">Export Your Data</h3>
        <p class="text-muted mb-4">Download your analytics data for external analysis</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('customer.analytics.export', ['type' => 'all']) }}" class="export-btn">
                <i class="bi bi-download"></i> Export All Data
            </a>
            <a href="{{ route('customer.analytics.export', ['type' => 'orders']) }}" class="export-btn">
                <i class="bi bi-bag"></i> Export Orders
            </a>
            <a href="{{ route('customer.analytics.export', ['type' => 'applications']) }}" class="export-btn">
                <i class="bi bi-briefcase"></i> Export Applications
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
class AnalyticsManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupCharts();
        this.animateElements();
    }

    setupCharts() {
        this.createOrdersChart();
        this.createApplicationsChart();
    }

    createOrdersChart() {
        const ctx = document.getElementById('ordersChart');
        if (!ctx) return;

        const monthlyData = @json($monthlyOrders);
        const labels = monthlyData.map(item => {
            const date = new Date(item.month + '-01');
            return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        });
        const data = monthlyData.map(item => item.count);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Orders',
                    data: data,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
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
                        beginAtZero: true,
                        grid: {
                            color: '#e2e8f0'
                        }
                    },
                    x: {
                        grid: {
                            color: '#e2e8f0'
                        }
                    }
                }
            }
        });
    }

    createApplicationsChart() {
        const ctx = document.getElementById('applicationsChart');
        if (!ctx) return;

        const monthlyData = @json($monthlyApplications);
        const labels = monthlyData.map(item => {
            const date = new Date(item.month + '-01');
            return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        });
        const data = monthlyData.map(item => item.count);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Applications',
                    data: data,
                    backgroundColor: '#10b981',
                    borderColor: '#059669',
                    borderWidth: 1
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
                        beginAtZero: true,
                        grid: {
                            color: '#e2e8f0'
                        }
                    },
                    x: {
                        grid: {
                            color: '#e2e8f0'
                        }
                    }
                }
            }
        });
    }

    animateElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.stat-card, .chart-card, .activity-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.analyticsManager = new AnalyticsManager();
});
</script>
@endpush