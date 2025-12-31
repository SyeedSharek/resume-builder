@extends('backend.vendor.layouts.app')

@section('title', 'Shortlisted Candidates')
@section('page-title', 'Shortlisted Candidates')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Shortlisted</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-star fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Interviewed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['interviewed'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-check fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Interview</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_interview'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Hired</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['hired'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-person-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-funnel me-2"></i>Filters & Actions
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <form id="filterForm" class="row g-3">
                        <div class="col-md-3">
                            <label for="job_id" class="form-label">Job Position</label>
                            <select class="form-select" id="job_id" name="job_id">
                                <option value="">All Jobs</option>
                                @foreach(auth()->user()->companies()->first()?->jobListings ?? [] as $job)
                                    <option value="{{ $job->id }}">{{ $job->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="interview_status" class="form-label">Interview Status</label>
                            <select class="form-select" id="interview_status" name="interview_status">
                                <option value="">All</option>
                                <option value="interviewed">Interviewed</option>
                                <option value="pending">Pending Interview</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                                <i class="bi bi-arrow-clockwise"></i> Clear
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bulk Actions</label>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success" onclick="bulkAction('hire')" id="bulkHire" disabled>
                            <i class="bi bi-person-check me-1"></i>Hire Selected
                        </button>
                        <button class="btn btn-danger" onclick="bulkAction('remove')" id="bulkRemove" disabled>
                            <i class="bi bi-x-circle me-1"></i>Remove Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shortlisted Candidates Table -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-star me-2"></i>Shortlisted Candidates
            </h6>
            <div>
                <span id="selectedCount" class="badge bg-info me-2">0 selected</span>
                <button class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                    <i class="bi bi-check-all"></i> Select All
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="shortlistTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="3%"><input type="checkbox" id="selectAllCheckbox"></th>
                            <th width="5%">#</th>
                            <th width="25%">Candidate</th>
                            <th width="20%">Job Position</th>
                            <th width="12%">Experience</th>
                            <th width="12%">Shortlisted Date</th>
                            <th width="13%">Interview Status</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.card { transition: all 0.3s ease; }
.card:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; }
.table th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; border: none; }
.btn-group .btn { margin: 0 1px; }
</style>
@endpush

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let selectedApplications = [];

$(document).ready(function() {
    var table = $('#shortlistTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("vendor.shortlist.data") }}',
            data: function(d) {
                d.job_id = $('#job_id').val();
                d.interview_status = $('#interview_status').val();
                d.date_from = $('#date_from').val();
                d.date_to = $('#date_to').val();
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return '<input type="checkbox" class="row-checkbox" data-id="' + row.id + '">';
                }
            },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'candidate_info', name: 'user.name' },
            { data: 'job_title', name: 'jobListing.title' },
            { data: 'experience', name: 'user.profile.experience_years' },
            { data: 'shortlisted_date', name: 'updated_at' },
            { data: 'interview_status', name: 'interview_status', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[5, 'desc']],
        pageLength: 25,
        responsive: true
    });

    // Filter functionality
    $('#job_id, #interview_status, #date_from, #date_to').on('change', function() {
        table.ajax.reload();
    });

    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#filterForm')[0].reset();
        table.ajax.reload();
    });

    // Checkbox handling
    $(document).on('change', '.row-checkbox', function() {
        const id = $(this).data('id');
        if ($(this).is(':checked')) {
            selectedApplications.push(id);
        } else {
            selectedApplications = selectedApplications.filter(item => item !== id);
        }
        updateBulkButtons();
    });

    $('#selectAllCheckbox').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.row-checkbox').prop('checked', isChecked);

        if (isChecked) {
            selectedApplications = [];
            $('.row-checkbox').each(function() {
                selectedApplications.push($(this).data('id'));
            });
        } else {
            selectedApplications = [];
        }
        updateBulkButtons();
    });
});

function updateBulkButtons() {
    const count = selectedApplications.length;
    $('#selectedCount').text(count + ' selected');
    $('#bulkHire, #bulkRemove').prop('disabled', count === 0);
}

function selectAll() {
    $('#selectAllCheckbox').prop('checked', true).trigger('change');
}

function scheduleInterview(id) {
    window.location.href = `/recruiter/applications/${id}`;
}

function hireCandidate(id) {
    Swal.fire({
        title: 'Hire Candidate?',
        text: 'This will mark the candidate as hired.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'Yes, hire!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.shortlist.hire", ":id") }}'.replace(':id', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success');
                        $('#shortlistTable').DataTable().ajax.reload();
                        location.reload();
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}

function removeFromShortlist(id) {
    Swal.fire({
        title: 'Remove from Shortlist?',
        text: 'This will remove the candidate from shortlist.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, remove!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.shortlist.remove", ":id") }}'.replace(':id', id),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success');
                        $('#shortlistTable').DataTable().ajax.reload();
                        location.reload();
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}

function bulkAction(action) {
    if (selectedApplications.length === 0) return;

    const actionText = action === 'hire' ? 'hire' : 'remove from shortlist';
    const confirmText = action === 'hire' ? 'Yes, hire them!' : 'Yes, remove them!';

    Swal.fire({
        title: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Selected Candidates?`,
        text: `This will ${actionText} ${selectedApplications.length} candidate(s).`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: action === 'hire' ? '#28a745' : '#d33',
        confirmButtonText: confirmText
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.shortlist.bulk-action") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    action: action,
                    applications: selectedApplications
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success');
                        selectedApplications = [];
                        $('#selectAllCheckbox').prop('checked', false);
                        $('#shortlistTable').DataTable().ajax.reload();
                        updateBulkButtons();
                        location.reload();
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}
</script>
@endpush
