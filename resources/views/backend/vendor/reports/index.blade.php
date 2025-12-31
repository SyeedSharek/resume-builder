@extends('backend.vendor.layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Reports Center</h2>
                        <p class="mb-0 opacity-75">Generate and export detailed reports</p>
                    </div>
                    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                        <i class="bi bi-plus-circle me-2"></i>Generate Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="bi bi-file-earmark-bar-graph fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total_reports'] }}</h3>
                    <p class="text-muted mb-0">Total Reports</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="bi bi-calendar-check fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['generated_today'] }}</h3>
                    <p class="text-muted mb-0">Generated Today</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="bi bi-clock fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['scheduled'] }}</h3>
                    <p class="text-muted mb-0">Scheduled</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="bi bi-download fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['exported'] }}</h3>
                    <p class="text-muted mb-0">Exported</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Reports -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Reports</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-earmark-text text-primary fs-2 mb-2"></i>
                                    <h6>Applications Report</h6>
                                    <p class="text-muted small">All job applications with status</p>
                                    <button class="btn btn-primary btn-sm" onclick="generateQuickReport('applications')">Generate</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center">
                                    <i class="bi bi-calendar-event text-warning fs-2 mb-2"></i>
                                    <h6>Interviews Report</h6>
                                    <p class="text-muted small">Scheduled and completed interviews</p>
                                    <button class="btn btn-warning btn-sm" onclick="generateQuickReport('interviews')">Generate</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-info">
                                <div class="card-body text-center">
                                    <i class="bi bi-briefcase text-info fs-2 mb-2"></i>
                                    <h6>Jobs Report</h6>
                                    <p class="text-muted small">Job postings performance</p>
                                    <button class="btn btn-info btn-sm" onclick="generateQuickReport('jobs')">Generate</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-success">
                                <div class="card-body text-center">
                                    <i class="bi bi-person-check text-success fs-2 mb-2"></i>
                                    <h6>Hiring Report</h6>
                                    <p class="text-muted small">Successful hires and metrics</p>
                                    <button class="btn btn-success btn-sm" onclick="generateQuickReport('hiring')">Generate</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Results -->
    <div class="row" id="reportResults" style="display: none;">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" id="reportTitle">Report Results</h5>
                    <div>
                        <button class="btn btn-outline-primary btn-sm me-2" onclick="exportReport('csv')">
                            <i class="bi bi-filetype-csv me-1"></i>Export CSV
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="exportReport('excel')">
                            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="reportSummary" class="mb-3"></div>
                    <div class="table-responsive">
                        <table class="table table-hover" id="reportTable">
                            <thead class="table-light" id="reportTableHead"></thead>
                            <tbody id="reportTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Report Modal -->
<div class="modal fade" id="generateReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Custom Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="customReportForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Report Type</label>
                        <select class="form-select" id="reportType" required>
                            <option value="">Select Report Type</option>
                            <option value="applications">Applications Report</option>
                            <option value="interviews">Interviews Report</option>
                            <option value="jobs">Jobs Report</option>
                            <option value="hiring">Hiring Report</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date Range</label>
                        <input type="text" class="form-control" id="dateRange" placeholder="Select date range">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Format</label>
                        <select class="form-select" id="reportFormat">
                            <option value="table">Table View</option>
                            <option value="csv">CSV Export</option>
                            <option value="excel">Excel Export</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script>
let currentReportData = null;

function generateQuickReport(type) {
    generateReport(type, null);
}

function generateReport(type, dateRange) {
    $.ajax({
        url: '{{ route("vendor.reports.store") }}',
        method: 'POST',
        data: {
            type: type,
            date_range: dateRange,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            currentReportData = response.data;
            displayReport(type, response);
        },
        error: function(xhr) {
            toastr.error('Failed to generate report');
        }
    });
}

function displayReport(type, response) {
    $('#reportTitle').text(type.charAt(0).toUpperCase() + type.slice(1) + ' Report');

    // Display summary
    let summaryHtml = '<div class="row">';
    Object.keys(response.summary).forEach(key => {
        summaryHtml += `
            <div class="col-md-3">
                <div class="text-center">
                    <h4 class="text-primary">${response.summary[key]}</h4>
                    <small class="text-muted">${key.replace('_', ' ').toUpperCase()}</small>
                </div>
            </div>
        `;
    });
    summaryHtml += '</div>';
    $('#reportSummary').html(summaryHtml);

    // Display table based on type
    let tableHead = '';
    let tableBody = '';

    switch(type) {
        case 'applications':
            tableHead = '<tr><th>Candidate</th><th>Job</th><th>Status</th><th>Applied Date</th></tr>';
            response.data.forEach(item => {
                tableBody += `
                    <tr>
                        <td>${item.user?.name || 'N/A'}</td>
                        <td>${item.job?.title || 'N/A'}</td>
                        <td><span class="badge bg-primary">${item.status}</span></td>
                        <td>${new Date(item.created_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
            break;
        case 'interviews':
            tableHead = '<tr><th>Candidate</th><th>Job</th><th>Status</th><th>Scheduled Date</th></tr>';
            response.data.forEach(item => {
                tableBody += `
                    <tr>
                        <td>${item.job_application?.user?.name || 'N/A'}</td>
                        <td>${item.job_application?.job?.title || 'N/A'}</td>
                        <td><span class="badge bg-warning">${item.status}</span></td>
                        <td>${new Date(item.scheduled_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
            break;
        case 'jobs':
            tableHead = '<tr><th>Job Title</th><th>Status</th><th>Applications</th><th>Posted Date</th></tr>';
            response.data.forEach(item => {
                tableBody += `
                    <tr>
                        <td>${item.title}</td>
                        <td><span class="badge bg-success">${item.status}</span></td>
                        <td>${item.applications_count}</td>
                        <td>${new Date(item.created_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
            break;
        case 'hiring':
            tableHead = '<tr><th>Candidate</th><th>Job</th><th>Hired Date</th></tr>';
            response.data.forEach(item => {
                tableBody += `
                    <tr>
                        <td>${item.user?.name || 'N/A'}</td>
                        <td>${item.job?.title || 'N/A'}</td>
                        <td>${new Date(item.updated_at).toLocaleDateString()}</td>
                    </tr>
                `;
            });
            break;
    }

    $('#reportTableHead').html(tableHead);
    $('#reportTableBody').html(tableBody);
    $('#reportResults').show();
}

function exportReport(format) {
    if (!currentReportData) {
        toastr.error('No report data to export');
        return;
    }

    toastr.success(`Exporting report as ${format.toUpperCase()}...`);
}

$('#customReportForm').submit(function(e) {
    e.preventDefault();
    let type = $('#reportType').val();
    let dateRange = $('#dateRange').val();

    $('#generateReportModal').modal('hide');
    generateReport(type, dateRange);
});
</script>
@endpush
