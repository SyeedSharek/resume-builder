{{--
    Admin Users Management Page
    Professional UI with statistics cards and enhanced DataTables
--}}
@extends('backend.admin.layouts.app')

@section('title', auto_lang('backend.users_management'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
    <style>
        .btn:disabled {
            pointer-events: auto;
            cursor: not-allowed;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-5">
        {{-- Page Header --}}
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                <div>
                    <h1 class="page-title-admin">{{ auto_lang('backend.users_management') }}</h1>
                    <p class="page-subtitle-admin">{{ auto_lang('backend.manage_users_desc') }}</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create User
                </a>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_users']) }}</span>
                        <p class="stats-label">{{ auto_lang('backend.total_users') }}</p>
                        <i class="bi bi-people stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['active_users']) }}</span>
                        <p class="stats-label">{{ auto_lang('backend.active_users') }}</p>
                        <i class="bi bi-person-check stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['inactive_users']) }}</span>
                        <p class="stats-label">Inactive Users</p>
                        <i class="bi bi-person-x stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['new_users_week']) }}</span>
                        <p class="stats-label">New This Week</p>
                        <i class="bi bi-calendar-week stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Users Table --}}
        {{-- Users Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">{{ auto_lang('backend.users_list') }}</h4>
                    </div>
                    <div class="card-body-admin">
                        {{-- Filter and Action Section --}}
                        <div class="row mb-3">
                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select class="form-select" id="role-filter">
                                    <option value="">All Roles</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-6 mb-2 mb-md-0">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <div class="input-group">
                                    <input type="text" class="form-control mb-2" id="search-input"
                                        placeholder="Search users...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-5 col-12 text-md-end text-center">
                                <div class="btn-group flex-wrap" role="group">
                                    <button type="button" class="btn btn-outline-primary mb-1" id="bulk-activate" disabled>
                                        <i class="bi bi-check-circle"></i> Activate
                                    </button>
                                    <button type="button" class="btn btn-outline-warning mb-1" id="bulk-suspend" disabled>
                                        <i class="bi bi-pause-circle"></i> Suspend
                                    </button>
                                    <button type="button" class="btn btn-outline-danger mb-1" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.users.export') }}" class="btn btn-outline-success mb-1"
                                        id="export-btn">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Responsive Table --}}
                        <div class="table-responsive">
                            <table class="table table-admin mb-0" id="users-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Avatar</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Last Activity</th>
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

    {{-- Role Change Modal --}}
    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change User Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="roleForm">
                        <div class="mb-3">
                            <label class="form-label">Select Role</label>
                            <select class="form-select" name="role_id" required>
                                <option value="">Choose Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveRole">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function initializeUsersTable() {
            if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
                setTimeout(initializeUsersTable, 100);
                return;
            }

            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: '{{ route('admin.users.list') }}',
                    data: function(d) {
                        d.role = $('#role-filter').val();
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
                            return '<input type="checkbox" class="user-checkbox" value="' + data + '">';
                        }
                    },
                    {
                        data: 'avatar',
                        name: 'avatar',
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
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role_badge',
                        name: 'role',
                        orderable: true,
                        searchable: true,
                        width: '100px'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        width: '100px'
                    },
                    {
                        data: 'last_activity',
                        name: 'last_activity',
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

            $('#role-filter, #status-filter').on('change', function() {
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
                $('.user-checkbox').prop('checked', this.checked);
                toggleBulkButtons();
            });

            $(document).on('change', '.user-checkbox', function() {
                toggleBulkButtons();
                const totalCheckboxes = $('.user-checkbox').length;
                const checkedCheckboxes = $('.user-checkbox:checked').length;
                $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes <
                    totalCheckboxes);
                $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
            });

            function toggleBulkButtons() {
                const checkedCount = $('.user-checkbox:checked').length;
                $('#bulk-activate, #bulk-suspend, #bulk-delete').prop('disabled', checkedCount === 0);
            }

            $('#bulk-activate').on('click', function() {
                performBulkAction('activate', 'Are you sure you want to activate selected users?');
            });

            $('#bulk-suspend').on('click', function() {
                performBulkAction('suspend', 'Are you sure you want to suspend selected users?');
            });

            $('#bulk-delete').on('click', function() {
                performBulkAction('delete',
                    'Are you sure you want to delete selected users? This action cannot be undone.');
            });

            function performBulkAction(action, confirmMessage) {
                const selectedIds = $('.user-checkbox:checked').map(function() {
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
                    $.ajax({
                        url: '{{ route('admin.users.bulk-action') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            action: action,
                            user_ids: selectedIds
                        },
                        success: function(response) {
                            if (response.success) {
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(response.message);
                                } else {
                                    alert(response.message);
                                }
                                table.ajax.reload();
                                $('#select-all').prop('checked', false);
                                toggleBulkButtons();
                            } else {
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(response.message);
                                } else {
                                    alert(response.message);
                                }
                            }
                        },
                        error: function(xhr) {
                            let message = 'Bulk action failed. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            if (typeof toastr !== 'undefined') {
                                toastr.error(message);
                            } else {
                                alert(message);
                            }
                        }
                    });
                }
            }

            $(document).on('click', '.action-btn', function(e) {
                e.preventDefault();
                const element = $(this);
                const url = element.data('url');
                const action = element.data('action');
                const confirmMessage = element.data('confirm');

                function executeAction() {
                    const method = action === 'delete' ? 'DELETE' : 'POST';

                    $.ajax({
                        url: url,
                        type: method,
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: method
                        },
                        success: function(response) {
                            if (response.success) {
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(response.message);
                                } else {
                                    alert(response.message);
                                }
                                table.ajax.reload();
                            } else {
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(response.message);
                                } else {
                                    alert(response.message);
                                }
                            }
                        },
                        error: function(xhr) {
                            let message = 'Action failed. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            if (typeof toastr !== 'undefined') {
                                toastr.error(message);
                            } else {
                                alert(message);
                            }
                        }
                    });
                }

                if (confirmMessage) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Confirm Action',
                            text: confirmMessage,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, proceed!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                executeAction();
                            }
                        });
                    } else if (confirm(confirmMessage)) {
                        executeAction();
                    }
                } else {
                    executeAction();
                }
            });

            // Role modal handlers
            let currentUserId = null;

            // When role modal is opened, capture the user id
            $(document).on('click', '[data-bs-target="#roleModal"]', function() {
                currentUserId = $(this).data('user-id');
                $('#roleForm select[name="role_id"]').val('');
            });

            // Save role changes
            $(document).on('click', '#saveRole', function() {
                const roleId = $('#roleForm select[name="role_id"]').val();
                if (!roleId || !currentUserId) return;

                $.post('{{ route('admin.users.change-role', ':id') }}'.replace(':id', currentUserId), {
                    _token: '{{ csrf_token() }}',
                    role_id: roleId
                }).done(function(response) {
                    if (response.success) {
                        $('#roleModal').modal('hide');
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message);
                        }
                        table.ajax.reload();
                    }
                }).fail(function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Role change failed. Please try again.');
                    }
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeUsersTable);
        } else {
            initializeUsersTable();
        }
    </script>
@endpush
