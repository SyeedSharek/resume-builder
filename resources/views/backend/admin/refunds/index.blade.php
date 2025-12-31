{{--
Admin Refunds Management Page
Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Refunds Management')

@push('styles')

    <style>
        .stats-label {
            color: white;
        }

        /* Main content width: desktop vs mobile */
        .main-content {
            margin-left: 130px;
            padding: 1rem;
            overflow-x: hidden;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                max-width: 100%;
            }

            /* Wrap action buttons on smaller screens */
            .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: .5rem;
            }

            .btn-group .btn {
                flex: 1 1 auto;
            }

            /* Stats cards spacing */
            .stats-card {
                margin-bottom: 1rem;
            }
        }

        /* Make table scrollable on small devices */
        .table-responsive {
            overflow-x: auto;
            max-width: 100%;
        }

        /* Ensure long text in table cells wraps nicely */
        /* Let text wrap if needed */
        .table td,
        .table th {
            white-space: normal;
            word-wrap: break-word;
        }

        /* Keep checkboxes / action buttons aligned */
        .table td:first-child,
        .table td:last-child {
            white-space: nowrap;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-5 main-content">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="page-title-admin">Refunds Management</h1>
                    <p class="page-subtitle-admin">Manage customer refund requests and processing</p>
                </div>
                <a href="{{ route('admin.refunds.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Refund
                </a>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4 g-2">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_refunds']) }}</span>
                        <div>
                            <p class="stats-label">Total Refunds</p>
                            <i class="bi bi-arrow-return-left stats-icon"></i>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['pending_refunds']) }}</span>
                        <p class="stats-label">Pending Refunds</p>
                        <i class="bi bi-clock stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['approved_refunds']) }}</span>
                        <p class="stats-label">Approved Refunds</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['total_amount'], 2) }}</span>
                        <p class="stats-label">Total Refunded</p>
                        <i class="bi bi-currency-dollar stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Refunds Table --}}
        <div class="row g-0">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Refunds List</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3 g-0">
                            <div class="col-md-2">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input"
                                        placeholder="Search refunds...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-7 text-end">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success" id="bulk-approve" disabled>
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="bulk-reject" disabled>
                                        <i class="bi bi-x-circle"></i> Reject
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.refunds.export') }}" class="btn btn-outline-info"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin" id="refunds-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Customer</th>
                                        <th>Invoice</th>
                                        <th>Amount</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Created</th>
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
        function initializeRefundsTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializeRefundsTable, 100);
                return;
            }

            var table = $('#refunds-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: '{{ route('admin.refunds.getRefunds') }}',
                    data: function(d) {
                        d.status = $('#status-filter').val();
                        d.search = $('#search-input').val();
                    }
                },
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                order: [
                    [0, 'desc']
                ],
                columns: [{
                        data: 'id',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        width: '40px',
                        render: function(data, type, row) {
                            return '<input type="checkbox" class="refund-checkbox" value="' + data + '">';
                        }
                    },
                    {
                        data: 'user_info',
                        name: 'user_info',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'invoice_info',
                        name: 'invoice_info',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'formatted_amount',
                        name: 'amount',
                        width: '100px'
                    },
                    {
                        data: 'reason',
                        name: 'reason',
                        render: function(data, type, row) {
                            return data.length > 50 ? data.substring(0, 50) + '...' : data;
                        }
                    },
                    {
                        data: 'status_badge',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        width: '100px'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        width: '120px'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    }
                ]
            });

            $('#status-filter').on('change', function() {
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
                $('.refund-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.refund-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.refund-checkbox').length;
                const checkedCheckboxes = $('.refund-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes <
                    totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.refund-checkbox:checked').length;
                $('#bulk-approve, #bulk-reject, #bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-approve').on('click', function() {
                performBulkAction('approve', 'Are you sure you want to approve selected refunds?');
            });

            $('#bulk-reject').on('click', function() {
                performBulkAction('reject', 'Are you sure you want to reject selected refunds?');
            });

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete',
                    'Are you sure you want to delete selected refunds? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.refund-checkbox:checked').map(function() {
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
                    $.post('{{ route('admin.refunds.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        refund_ids: selectedIds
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
                    $.post(url, {
                        _token: '{{ csrf_token() }}'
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
            document.addEventListener('DOMContentLoaded', initializeRefundsTable);
        } else {
            initializeRefundsTable();
        }
    </script>
@endpush
