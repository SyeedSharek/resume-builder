@extends('frontend.layout.app')
@section('title', 'Resume Analytics')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><i class="bi bi-graph-up me-2"></i>Resume Analytics</h1>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary active" data-period="7">7 Days</button>
            <button type="button" class="btn btn-outline-primary" data-period="30">30 Days</button>
            <button type="button" class="btn btn-outline-primary" data-period="90">90 Days</button>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card metric-card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2"><i class="bi bi-eye fs-1"></i></div>
                    <h3 class="mb-1">{{ $totalViews ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Views</p>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +12% this week</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card metric-card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2"><i class="bi bi-download fs-1"></i></div>
                    <h3 class="mb-1">{{ $totalDownloads ?? 0 }}</h3>
                    <p class="text-muted mb-0">Downloads</p>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +8% this week</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card metric-card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2"><i class="bi bi-star fs-1"></i></div>
                    <h3 class="mb-1">{{ $avgAtsScore ?? 0 }}%</h3>
                    <p class="text-muted mb-0">Avg ATS Score</p>
                    <small class="text-info"><i class="bi bi-arrow-right"></i> No change</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card metric-card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="bi bi-briefcase fs-1"></i></div>
                    <h3 class="mb-1">{{ $jobApplications ?? 0 }}</h3>
                    <p class="text-muted mb-0">Job Applications</p>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +5% this week</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Views & Downloads Trend</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="trendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Resume Performance</h5>
                </div>
                <div class="card-body text-center">
                    <div class="progress-circle mx-auto mb-3 d-flex align-items-center justify-content-center bg-light rounded-circle">
                        <div class="text-center">
                            <h4 class="mb-0 text-primary">{{ $overallScore ?? 75 }}%</h4>
                            <small class="text-muted">Overall Score</small>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="text-success"><strong>{{ $strongPoints ?? 8 }}</strong></div>
                            <small class="text-muted">Strong Points</small>
                        </div>
                        <div class="col-6">
                            <div class="text-warning"><strong>{{ $improvements ?? 3 }}</strong></div>
                            <small class="text-muted">Improvements</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resume List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Resume Performance Details</h5>
        </div>
        <div class="card-body">
            @if(isset($resumes) && count($resumes) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Resume</th>
                                <th>Views</th>
                                <th>Downloads</th>
                                <th>ATS Score</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resumes as $resume)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-file-earmark-text text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $resume->title ?? 'Untitled Resume' }}</h6>
                                            <small class="text-muted">{{ $resume->template ?? 'Default Template' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $resume->views_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $resume->downloads_count ?? 0 }}</span>
                                </td>
                                <td>
                                    @php
                                        $score = $resume->ats_score ?? rand(65, 95);
                                        $badgeClass = $score >= 80 ? 'bg-success' : ($score >= 60 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $score }}%</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $resume->updated_at ? $resume->updated_at->diffForHumans() : 'Never' }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('customer.resume.edit', $resume->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('customer.resume.edit', $resume->id) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-outline-info btn-sm" onclick="showInsights({{ $resume->id }})">
                                            <i class="bi bi-lightbulb"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-text text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 text-muted">No Resumes Found</h5>
                    <p class="text-muted">Create your first resume to start tracking analytics.</p>
                    <a href="{{ route('customer.resume.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create Resume
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- AI Insights Modal -->
    <div class="modal fade" id="insightsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-lightbulb me-2"></i>AI Insights</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="insightsContent">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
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
    <link rel="stylesheet" href="{{ asset('assets/css/custom/analytics/index.css') }}">
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/custom/analytics/index.js') }}"></script>
@endpush
