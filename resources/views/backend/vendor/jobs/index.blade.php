@extends('backend.vendor.layouts.app')

@section('title', 'Job Listings')

@push('styles')
    <style>
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            overflow: hidden;
            position: relative;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }

        .stats-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stats-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stats-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .filter-card {
            background: #f8f9fa;
            border-radius: 15px;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .modern-table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f1f3f4;
        }

        .btn-modern {
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold">Job Management</h1>
                        <p class="text-muted mb-0">Manage your job postings and track applications</p>
                    </div>
                    <a href="{{ route('vendor.jobs.create') }}" class="btn btn-primary btn-modern">
                        <i class="bi bi-plus-circle me-2"></i>Post New Job
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Jobs</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['total_jobs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-briefcase" style="font-size: 2rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card success h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Active Jobs</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['active_jobs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card info h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Applications</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['total_applications'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people" style="font-size: 2rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stats-card warning h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Urgent Jobs</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['urgent_jobs'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle" style="font-size: 2rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card filter-card mb-4">
            <div class="card-body">
                <h6 class="card-title mb-3"><i class="bi bi-funnel me-2"></i>Filters</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="paused">Paused</option>
                            <option value="closed">Closed</option>
                            <option value="filled">Filled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Priority</label>
                        <select class="form-select" id="priorityFilter">
                            <option value="all">All Priorities</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Category</label>
                        <select class="form-select" id="categoryFilter">
                            <option value="all">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Work Type</label>
                        <select class="form-select" id="workTypeFilter">
                            <option value="all">All Types</option>
                            <option value="on-site">On-site</option>
                            <option value="remote">Remote</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="clearFilters">
                            <i class="bi bi-x-circle me-1"></i>Clear Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jobs Table -->
        <div class="card modern-table">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="jobsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Work Type</th>
                                <th>Location</th>
                                <th>Salary</th>
                                <th>Applications</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Posted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function waitForJQuery(callback) {
            if (typeof window.$ !== 'undefined') {
                callback();
            } else {
                setTimeout(() => waitForJQuery(callback), 50);
            }
        }

        waitForJQuery(() => {
            $(document).ready(function() {
                var table = $('#jobsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('vendor.jobs.data') }}',
                        data: function(d) {
                            d.status = $('#statusFilter').val();
                            d.priority = $('#priorityFilter').val();
                            d.category = $('#categoryFilter').val();
                            d.work_type = $('#workTypeFilter').val();
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'category_name',
                            name: 'jobCategory.name'
                        },
                        {
                            data: 'work_type',
                            name: 'work_type'
                        },
                        {
                            data: 'location',
                            name: 'location'
                        },
                        {
                            data: 'salary_range',
                            name: 'salary_range',
                            orderable: false
                        },
                        {
                            data: 'applications_count',
                            name: 'applications_count',
                            orderable: false
                        },
                        {
                            data: 'status_badge',
                            name: 'status',
                            orderable: false
                        },
                        {
                            data: 'priority_badge',
                            name: 'priority',
                            orderable: false
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    order: [
                        [9, 'desc']
                    ],
                    pageLength: 25,
                    responsive: true,
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                    language: {
                        "search": "",
                        "searchPlaceholder": "Search jobs...",
                        "lengthMenu": "Show _MENU_ jobs per page",
                        "info": "Showing _START_ to _END_ of _TOTAL_ jobs",
                        "infoEmpty": "No jobs found",
                        "infoFiltered": "(filtered from _MAX_ total jobs)"
                    }
                });

                // Filter event handlers
                $('#statusFilter, #priorityFilter, #categoryFilter, #workTypeFilter').change(function() {
                    table.draw();
                });

                // Clear filters
                $('#clearFilters').click(function() {
                    $('#statusFilter, #priorityFilter, #categoryFilter, #workTypeFilter').val(
                        'all');
                    table.draw();
                });
            });

            // function deleteJob(id) {
            //     Swal.fire({
            //         title: 'Are you sure?',
            //         text: "You won't be able to revert this!",
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#d33',
            //         cancelButtonColor: '#3085d6',
            //         confirmButtonText: 'Yes, delete it!'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $.ajax({
            //                 url: `/recruiter/jobs/${id}`,
            //                 type: 'DELETE',
            //                 data: {
            //                     _token: '{{ csrf_token() }}'
            //                 },
            //                 success: function(response) {
            //                     if (response.success) {
            //                         $('#jobsTable').DataTable().ajax.reload();
            //                         Swal.fire(
            //                             'Deleted!',
            //                             response.message,
            //                             'success'
            //                         );
            //                     }
            //                 },
            //                 error: function() {
            //                     Swal.fire(
            //                         'Error!',
            //                         'Something went wrong.',
            //                         'error'
            //                     );
            //                 }
            //             });
            //         }
            //     });
            // }

            window.deleteJob = function(id) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/recruiter/jobs/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#jobsTable').DataTable().ajax.reload();
                                    Swal.fire(
                                        'Deleted!',
                                        response.message,
                                        'success'
                                    );
                                }
                            },
                            error: function() {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            }


        });
    </script>
@endpush
