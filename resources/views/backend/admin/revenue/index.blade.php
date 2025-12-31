{{-- 
    Admin Revenue Management Page
    Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Revenue Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
    <style>
        @media (max-width: 991.98px) {
            body {
                overflow-x: hidden;
            }
            .btn-group {
                display: flex;
                flex-wrap: wrap;
            }
            .btn-group .btn {
                flex: 1 1 auto;
            }
        }
        .table-responsive{
            overflow-x: auto;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-5">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="page-title-admin">Revenue Management</h1>
                    <p class="page-subtitle-admin">Track and manage all revenue streams</p>
                </div>
                <a href="{{ route('admin.revenue.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Revenue
                </a>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['total_revenue'], 2) }}</span>
                        <p class="stats-label">Total Revenue</p>
                        <i class="bi bi-currency-dollar stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['completed_revenue'], 2) }}</span>
                        <p class="stats-label">Completed Revenue</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['pending_revenue'], 2) }}</span>
                        <p class="stats-label">Pending Revenue</p>
                        <i class="bi bi-clock stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_records']) }}</span>
                        <p class="stats-label">Total Records</p>
                        <i class="bi bi-list-ul stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Revenue Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Revenue Records</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="failed">Failed</option>
                                    <option value="refunded">Refunded</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="source-filter">
                                    <option value="">All Sources</option>
                                    <option value="subscription">Subscription</option>
                                    <option value="course">Course</option>
                                    <option value="job_posting">Job Posting</option>
                                    <option value="commission">Commission</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input"
                                        placeholder="Search revenue...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-md-5">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success" id="bulk-completed" disabled>
                                        <i class="bi bi-check-circle"></i> Mark Completed
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="bulk-pending" disabled>
                                        <i class="bi bi-clock"></i> Mark Pending
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.revenue.export') }}" class="btn btn-outline-success"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin" id="revenue-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Source</th>
                                        <th>Amount</th>
                                        <th>Net Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function initializeRevenueTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializeRevenueTable, 100);
                return;
            }

            var table = $('#revenue-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                ajax: {
                    url: '{{ route('admin.revenue.list') }}',
                    data: function(d) {
                        d.status = $('#status-filter').val();
                        d.source = $('#source-filter').val();
                        d.search = $('#search-input').val();
                    }
                },
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[0, 'desc']],
                columns: [
                    {
                        data: 'id',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        width: '40px',
                        render: function(data, type, row) {
                            return '<input type="checkbox" class="revenue-checkbox" value="' + data + '">';
                        }
                    },
                    { data: 'id', name: 'id' },
                    { data: 'user_name', name: 'user.name' },
                    { data: 'source_display', name: 'source_type' },
                    { data: 'formatted_amount', name: 'amount' },
                    { data: 'formatted_net_amount', name: 'net_amount' },
                    { data: 'status_badge', name: 'status', width: '100px' },
                    { data: 'revenue_date', name: 'revenue_date', width: '120px' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, width: '150px' }
                ]
            });

            $('#status-filter, #source-filter').on('change', function() {
                table.ajax.reload();
            });

            $('#search-btn').on('click', function() {
                table.ajax.reload();
            });

            $('#search-input').on('keypress', function(e) {
                if (e.which == 13) {
                    table.ajax.reload();
                }
            });

            $('#select-all').on('change', function() {
                $('.revenue-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.revenue-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.revenue-checkbox').length;
                const checkedCheckboxes = $('.revenue-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.revenue-checkbox:checked').length;
                $('#bulk-completed, #bulk-pending, #bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-completed').on('click', function() {
                performBulkAction('completed', 'Are you sure you want to mark selected records as completed?');
            });

            $('#bulk-pending').on('click', function() {
                performBulkAction('pending', 'Are you sure you want to mark selected records as pending?');
            });

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete', 'Are you sure you want to delete selected records? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.revenue-checkbox:checked').map(function() {
                    return this.value;
                }).get();

                if (selectedIds.length === 0) return;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Confirm Action',
                        text: confirmMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, proceed'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            executeBulkAction();
                        }
                    });
                } else {
                    if (confirm(confirmMessage)) {
                        executeBulkAction();
                    }
                }

                function executeBulkAction() {
                    $.post('{{ route('admin.revenue.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        revenue_ids: selectedIds
                    }).done(function(response) {
                        if (response.success) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.message);
                            }
                            table.ajax.reload();
                            $('#select-all').prop('checked', false);
                            toggleBulkButtons();
                        } else {
                            if (typeof toastr !== 'undefined') {
                                toastr.error(response.message);
                            }
                        }
                    }).fail(function() {
                        if (typeof toastr !== 'undefined') {
                            toastr.error('Bulk action failed. Please try again.');
                        }
                    });
                }
            }

            $(document).on('click', '.action-btn', function(e) {
                e.preventDefault();
                const url = $(this).data('url');
                const action = $(this).data('action');
                const confirm = $(this).data('confirm');

                if (confirm) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Confirm Action',
                            text: confirm,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, proceed'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                executeAction();
                            }
                        });
                        return;
                    } else if (!window.confirm(confirm)) {
                        return;
                    }
                }

                executeAction();

                function executeAction() {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        }
                    }).done(function(response) {
                        if (response.success) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.message);
                            }
                            table.ajax.reload();
                        } else {
                            if (typeof toastr !== 'undefined') {
                                toastr.error(response.message);
                            }
                        }
                    }).fail(function() {
                        if (typeof toastr !== 'undefined') {
                            toastr.error('Action failed. Please try again.');
                        }
                    });
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeRevenueTable);
        } else {
            initializeRevenueTable();
        }
    </script>
@endpush