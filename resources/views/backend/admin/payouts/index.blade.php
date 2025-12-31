{{-- 
    Admin Payouts Management Page
    Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Payout Management')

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
                    <h1 class="page-title-admin">Payout Management</h1>
                    <p class="page-subtitle-admin">Manage instructor payout requests and earnings</p>
                </div>
                <a href="{{ route('admin.payouts.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Payout
                </a>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['pending_amount'], 2) }}</span>
                        <p class="stats-label">Pending Amount</p>
                        <i class="bi bi-clock stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['approved_amount'], 2) }}</span>
                        <p class="stats-label">Approved Amount</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">${{ number_format($stats['paid_amount'], 2) }}</span>
                        <p class="stats-label">Paid Amount</p>
                        <i class="bi bi-cash-stack stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_payouts']) }}</span>
                        <p class="stats-label">Total Payouts</p>
                        <i class="bi bi-list-ul stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payouts Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Payout Requests</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="paid">Paid</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="method-filter">
                                    <option value="">All Methods</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="stripe">Stripe</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input"
                                        placeholder="Search payouts...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-md-5">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success" id="bulk-approve" disabled>
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                    <button type="button" class="btn btn-outline-info" id="bulk-mark-paid" disabled>
                                        <i class="bi bi-cash"></i> Mark Paid
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="bulk-reject" disabled>
                                        <i class="bi bi-x-circle"></i> Reject
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.payouts.export') }}" class="btn btn-outline-success"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin" id="payouts-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>ID</th>
                                        <th>Instructor</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Requested</th>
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
        function initializePayoutsTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializePayoutsTable, 100);
                return;
            }

            var table = $('#payouts-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                ajax: {
                    url: '{{ route('admin.payouts.list') }}',
                    data: function(d) {
                        d.status = $('#status-filter').val();
                        d.method = $('#method-filter').val();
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
                            return '<input type="checkbox" class="payout-checkbox" value="' + data + '">';
                        }
                    },
                    { data: 'id', name: 'id' },
                    { data: 'user_name', name: 'user.name' },
                    { data: 'formatted_amount', name: 'amount' },
                    { data: 'payment_method', name: 'payment_method' },
                    { data: 'status_badge', name: 'status', width: '100px' },
                    { data: 'requested_at', name: 'requested_at', width: '120px' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, width: '150px' }
                ]
            });

            $('#status-filter, #method-filter').on('change', function() {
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
                $('.payout-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.payout-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.payout-checkbox').length;
                const checkedCheckboxes = $('.payout-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.payout-checkbox:checked').length;
                $('#bulk-approve, #bulk-mark-paid, #bulk-reject, #bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-approve').on('click', function() {
                performBulkAction('approve', 'Are you sure you want to approve selected payouts?');
            });

            $('#bulk-mark-paid').on('click', function() {
                performBulkAction('mark_paid', 'Are you sure you want to mark selected payouts as paid?');
            });

            $('#bulk-reject').on('click', function() {
                performBulkAction('reject', 'Are you sure you want to reject selected payouts?');
            });

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete', 'Are you sure you want to delete selected payouts? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.payout-checkbox:checked').map(function() {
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
                    $.post('{{ route('admin.payouts.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        payout_ids: selectedIds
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
                    const method = action === 'delete' ? 'DELETE' : 'POST';
                    $.ajax({
                        url: url,
                        type: method,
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
            document.addEventListener('DOMContentLoaded', initializePayoutsTable);
        } else {
            initializePayoutsTable();
        }
    </script>
@endpush