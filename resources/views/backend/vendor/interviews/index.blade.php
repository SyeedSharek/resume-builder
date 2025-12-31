@extends('backend.vendor.layouts.app')

@section('title', 'Interviews')
@section('page-title', 'Interviews')

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Interviews</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-calendar-event fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Upcoming</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['scheduled'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-clock fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Today</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['today'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-calendar-day fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Completed</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Interview Management</h1>
                        <p class="text-muted mb-0">Manage and track all candidate interviews</p>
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
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Interviews</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="today">Today</option>
                            <option value="past">Past</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="job_id" class="form-label">Job Position</label>
                        <select class="form-select" id="job_id" name="job_id">
                            <option value="">All Jobs</option>
                            @foreach (auth()->user()->companies()->first()?->jobListings ?? [] as $job)
                                <option value="{{ $job->id }}">{{ $job->title }}</option>
                            @endforeach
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
        </div>

        <!-- Interviews Table -->
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list-ul me-2"></i>All Interviews
                </h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-download"></i> Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="exportData('excel')"><i
                                    class="bi bi-file-earmark-excel me-2"></i>Excel</a></li>
                        <li><a class="dropdown-item" href="#" onclick="exportData('pdf')"><i
                                    class="bi bi-file-earmark-pdf me-2"></i>PDF</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="interviewsTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Candidate</th>
                                <th width="25%">Job Position</th>
                                <th width="20%">Interview Date</th>
                                <th width="10%">Status</th>
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Reschedule Interview Modal -->
    <div class="modal fade" id="rescheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reschedule Interview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rescheduleForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reschedule_date" class="form-label">New Date & Time</label>
                            <input type="datetime-local" class="form-control" id="reschedule_date" name="scheduled_at"
                                required min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-3">
                            <label for="reschedule_notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="reschedule_notes" name="notes" rows="3" maxlength="500"></textarea>
                            <div class="form-text">Reason for rescheduling or additional notes.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Reschedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .border-left-secondary {
            border-left: 0.25rem solid #858796 !important;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
        }

        .btn-group .btn {
            margin: 0 1px;
        }

        .badge {
            font-size: 0.75em;
            padding: 0.5em 0.75em;
        }

        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- DataTables JS (optional if you're using it) -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let currentInterviewId = null;

        $(document).ready(function() {
            var table = $('#interviewsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('vendor.interviews.data') }}',
                    data: function(d) {
                        d.status = $('#status').val();
                        d.job_id = $('#job_id').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'candidate_name',
                        name: 'jobApplication.user.name'
                    },
                    {
                        data: 'job_title',
                        name: 'jobApplication.jobListing.title'
                    },
                    {
                        data: 'interview_date',
                        name: 'scheduled_at'
                    },
                    {
                        data: 'status_badge',
                        name: 'scheduled_at',
                        orderable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [3, 'asc']
                ],
                pageLength: 25,
                responsive: true,
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
                    emptyTable: '<div class="text-center py-4"><i class="bi bi-calendar-x display-4 text-muted"></i><br><span class="text-muted">No interviews found</span></div>'
                }
            });

            // Filter functionality
            $('#status, #job_id, #date_from, #date_to').on('change', function() {
                table.ajax.reload();
            });

            // Clear filters
            $('#clearFilters').on('click', function() {
                $('#filterForm')[0].reset();
                table.ajax.reload();
            });

            // Reschedule form handler
            $('#rescheduleForm').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    _token: '{{ csrf_token() }}',
                    scheduled_at: $('#reschedule_date').val(),
                    notes: $('#reschedule_notes').val()
                };

                $.ajax({
                    url: `/recruiter/interviews/${currentInterviewId}/reschedule`,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            // Bootstrap 5 modal hide
                            var modalEl = document.getElementById('rescheduleModal');
                            var modal = bootstrap.Modal.getInstance(modalEl); // modal instance
                            if (!modal) {
                                modal = new bootstrap.Modal(modalEl);
                            }
                            modal.hide();

                            // Form reset
                            $('#rescheduleForm')[0].reset();

                            // Reload DataTable
                            table.ajax.reload();

                            // SweetAlert success
                            Swal.fire('Success!', response.message, 'success');
                        }
                    },

                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        let errorMessage = 'Please check your input and try again.';

                        if (errors) {
                            errorMessage = Object.values(errors).flat().join('\n');
                        }

                        Swal.fire('Error!', errorMessage, 'error');
                    }
                });
            });
        });

        function deleteInterview(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will cancel the interview permanently!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/recruiter/interviews/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#interviewsTable').DataTable().ajax.reload();
                                Swal.fire('Cancelled!', response.message, 'success');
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

        function rescheduleInterview(id) {
            currentInterviewId = id;

            var modalEl = document.getElementById('rescheduleModal');
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }


        function exportData(format) {
            Swal.fire('Info', `Export to ${format.toUpperCase()} functionality will be implemented soon.`, 'info');
        }
    </script>
@endpush
