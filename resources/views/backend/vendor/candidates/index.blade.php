@extends('backend.vendor.layouts.app')

@section('title', 'Candidates')
@section('page-title', 'Candidates')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Candidates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">New Applications</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['applied'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-person-plus fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Shortlisted</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['shortlisted'] }}</div>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Hired</div>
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
                <i class="bi bi-funnel me-2"></i>Filters
            </h6>
        </div>
        <div class="card-body">
            <form id="filterForm" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Application Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="reviewed">Reviewed</option>
                        <option value="shortlisted">Shortlisted</option>
                        <option value="rejected">Rejected</option>
                        <option value="hired">Hired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="job_id" class="form-label">Job Position</label>
                    <select class="form-select" id="job_id" name="job_id">
                        <option value="">All Jobs</option>
                        @foreach(auth()->user()->companies()->first()?->jobListings ?? [] as $job)
                            <option value="{{ $job->id }}">{{ $job->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="experience" class="form-label">Min Experience</label>
                    <select class="form-select" id="experience" name="experience">
                        <option value="">Any</option>
                        <option value="1">1+ years</option>
                        <option value="3">3+ years</option>
                        <option value="5">5+ years</option>
                        <option value="10">10+ years</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" placeholder="City/State">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                        <i class="bi bi-arrow-clockwise"></i> Clear
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Candidates Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-list-ul me-2"></i>All Candidates
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="candidatesTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Candidate</th>
                            <th width="15%">Experience</th>
                            <th width="20%">Location</th>
                            <th width="10%">Applications</th>
                            <th width="15%">Latest Status</th>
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
</style>
@endpush

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    var table = $('#candidatesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("vendor.candidates.data") }}',
            data: function(d) {
                d.status = $('#status').val();
                d.job_id = $('#job_id').val();
                d.experience = $('#experience').val();
                d.location = $('#location').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'candidate_info', name: 'name' },
            { data: 'experience', name: 'profile.experience_years' },
            { data: 'location', name: 'profile.location' },
            { data: 'applications_count', name: 'applications_count', orderable: false, searchable: false },
            { data: 'latest_status', name: 'latest_status', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']],
        pageLength: 25,
        responsive: true
    });

    $('#status, #job_id, #experience, #location').on('change keyup', function() {
        table.ajax.reload();
    });

    $('#clearFilters').on('click', function() {
        $('#filterForm')[0].reset();
        table.ajax.reload();
    });
});
</script>

<script>
function shortlistCandidate(id) {
    console.log("Shortlist Candidate ID:", id);

    // উদাহরণ AJAX call
    $.ajax({
        url: '/candidates/' + id + '/shortlist',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.fire('Success!', response.message, 'success');
        },
        error: function(xhr) {
            Swal.fire('Error!', 'Something went wrong', 'error');
        }
    });
}
</script>

@endpush
