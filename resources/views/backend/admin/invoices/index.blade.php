{{--
    Admin Invoices Management Page
    Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Invoices Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush


@section('content')
    <div class="container-fluid mt-5 p-0">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                <div>
                    <h1 class="page-title-admin">Invoices Management</h1>
                    <p class="page-subtitle-admin">Manage all invoices and billing information</p>
                </div>
                <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Invoice
                </a>
            </div>
        </div>








        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['total_invoices']) }}</span>
                        <p class="stats-label">Total Invoices</p>
                        <i class="bi bi-receipt stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['pending_invoices']) }}</span>
                        <p class="stats-label">Pending Invoices</p>
                        <i class="bi bi-clock stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['paid_invoices']) }}</span>
                        <p class="stats-label">Paid Invoices</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body custom-style">
                        <span class="stats-number">${{ number_format($stats['total_revenue'], 2) }}</span>
                        <p class="stats-label">Total Revenue</p>
                        <i class="bi bi-currency-dollar stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Invoices Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Invoices List</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3">
                            <div class="col-md-4 col-12 mb-2 mb-md-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input"
                                        placeholder="Search invoices...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="overdue">Overdue</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select class="form-select" id="type-filter">
                                    <option value="">All Types</option>
                                    <option value="subscription">Subscription</option>
                                    <option value="course">Course</option>
                                    <option value="service">Service</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-12 text-md-end text-center">
                                <div class="btn-group flex-wrap" role="group">
                                    <button type="button" class="btn btn-outline-danger mb-1" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete Selected
                                    </button>
                                    <a href="{{ route('admin.invoices.export') }}" class="btn btn-outline-success mb-1"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Responsive Table --}}
                        <div class="table-responsive">
                            <table class="table table-admin mb-0" id="invoices-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Invoice #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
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
        function initializeInvoicesTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializeInvoicesTable, 100);
                return;
            }

            var table = $('#invoices-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                ajax: {
                    url: '{{ route('admin.invoices.list') }}',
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
                            return '<input type="checkbox" class="invoice-checkbox" value="' + data + '">';
                        }
                    },
                    {
                        data: 'invoice_number',
                        name: 'invoice_number',
                        render: function(data, type, row) {
                            return '<strong>' + data + '</strong>';
                        }
                    },
                    {
                        data: 'user_info',
                        name: 'user_info',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'formatted_amount',
                        name: 'total_amount',
                        width: '100px'
                    },
                    {
                        data: 'status_badge',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        width: '100px'
                    },
                    {
                        data: 'due_date',
                        name: 'due_date',
                        width: '120px'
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
                $('.invoice-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.invoice-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.invoice-checkbox').length;
                const checkedCheckboxes = $('.invoice-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes <
                totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.invoice-checkbox:checked').length;
                $('#bulk-mark-paid, #bulk-mark-overdue, #bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-mark-paid').on('click', function() {
                performBulkAction('mark-paid', 'Are you sure you want to mark selected invoices as paid?');
            });

            $('#bulk-mark-overdue').on('click', function() {
                performBulkAction('mark-overdue', 'Are you sure you want to mark selected invoices as overdue?');
            });

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete',
                    'Are you sure you want to delete selected invoices? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.invoice-checkbox:checked').map(function() {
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
                    $.post('{{ route('admin.invoices.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        invoice_ids: selectedIds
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
            document.addEventListener('DOMContentLoaded', initializeInvoicesTable);
        } else {
            initializeInvoicesTable();
        }
    </script>
@endpush
