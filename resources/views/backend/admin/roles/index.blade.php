t{{-- 
    Admin Roles Management Page
    Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Roles & Permissions')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5 p-0">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                <div>
                    <h1 class="page-title-admin">Roles & Permissions</h1>
                    <p class="page-subtitle-admin">Manage user roles and their permissions across the platform</p>
                </div>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Role
                </a>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['total_roles']) }}</span>
                        <p class="stats-label">Total Roles</p>
                        <i class="bi bi-shield-check stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['active_roles']) }}</span>
                        <p class="stats-label">Active Roles</p>
                        <i class="bi bi-shield-fill-check stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-secondary">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['inactive_roles']) }}</span>
                        <p class="stats-label">Inactive Roles</p>
                        <i class="bi bi-shield-x stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['total_users']) }}</span>
                        <p class="stats-label">Total Users</p>
                        <i class="bi bi-people stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['assigned_users']) }}</span>
                        <p class="stats-label">Assigned Users</p>
                        <i class="bi bi-person-check stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body custom-style">
                        <span class="stats-number">{{ number_format($stats['unassigned_users']) }}</span>
                        <p class="stats-label">Unassigned Users</p>
                        <i class="bi bi-person-x stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Roles Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">Roles List</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3">
                            <div class="col-md-4 col-12 mb-2 mb-md-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input"
                                        placeholder="Search roles...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select id="guard-filter" class="form-select">
                                    <option value="">All Guards</option>
                                    <option value="web">web</option>
                                    <option value="api">api</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select id="status-filter" class="form-select">
                                    <option value="">All Statuses</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-12 text-md-end text-center">
                                <div class="btn-group flex-wrap" role="group">
                                    <button type="button" class="btn btn-outline-danger mb-1" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete Selected
                                    </button>
                                    <a href="{{ route('admin.roles.export') }}" class="btn btn-outline-success mb-1"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Responsive Table --}}
                        <div class="table-responsive">
                            <table class="table table-admin mb-0" id="roles-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Icon</th>
                                        <th>Role Name</th>
                                        <th>Description</th>
                                        <th>Users</th>
                                        <th>Permissions</th>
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
        function initializeRolesTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializeRolesTable, 100);
                return;
            }

            var table = $('#roles-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: '{{ route('admin.roles.list') }}',
                    data: function(d) {
                        d.search = $('#search-input').val();
                        d.guard_name = $('#guard-filter').val();
                        d.is_active = $('#status-filter').val();
                    }
                },
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                order: [
                    [7, 'desc']
                ],
                columns: [{
                        data: 'id',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        width: '40px',
                        render: function(data, type, row) {
                            return '<input type="checkbox" class="role-checkbox" value="' + data + '">';
                        }
                    },
                    {
                        data: 'role_icon',
                        name: 'role_icon',
                        orderable: false,
                        searchable: false,
                        width: '50px'
                    },
                    {
                        data: 'name',
                        name: 'name',
                        render: function(data, type, row) {
                            return '<strong>' + data + '</strong>';
                        }
                    },
                    {
                        data: 'description',
                        name: 'description',
                    },
                    {
                        data: 'users_count',
                        name: 'users_count',
                        orderable: true,
                        searchable: false,
                        width: '100px'
                    },
                    {
                        data: 'permissions_count',
                        name: 'permissions_count',
                        orderable: false,
                        searchable: false,
                        width: '120px'
                    },
                    {
                        data: 'status',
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

            $('#search-btn').on('click', function() {
                table.ajax.reload();
            });

            $('#search-input').on('keypress', function(e) {
                if (e.which == 13) {
                    table.ajax.reload();
                }
            });

            // Filters: guard and status reload table on change
            $('#guard-filter, #status-filter').on('change', function() {
                table.ajax.reload();
            });

            // Keep export URL in sync with filters
            $('#export-btn').on('click', function(e) {
                e.preventDefault();
                var base = $(this).attr('href');
                var params = {
                    search: $('#search-input').val(),
                    guard_name: $('#guard-filter').val(),
                    is_active: $('#status-filter').val()
                };
                var query = $.param(params);
                // Remove empty params from query
                query = query.split('&').filter(function(p) {
                    return p.split('=')[1] !== '';
                }).join('&');
                var url = base + (query ? ('?' + query) : '');
                window.location = url;
            });

            $('#select-all').on('change', function() {
                $('.role-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.role-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.role-checkbox').length;
                const checkedCheckboxes = $('.role-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes <
                    totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.role-checkbox:checked').length;
                $('#bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete',
                    'Are you sure you want to delete selected roles? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.role-checkbox:checked').map(function() {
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
                    $.post('{{ route('admin.roles.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        role_ids: selectedIds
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
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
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
            document.addEventListener('DOMContentLoaded', initializeRolesTable);
        } else {
            initializeRolesTable();
        }
    </script>
@endpush
