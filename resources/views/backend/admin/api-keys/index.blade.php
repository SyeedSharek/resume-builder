@extends('backend.admin.layouts.app')

@section('title', 'API Keys Management')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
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
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="page-title-admin">API Keys Management</h1>
                    <p class="page-subtitle-admin">Manage API keys and integrations</p>
                </div>
                <a href="{{ route('admin.api-keys.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add API Key
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_keys']) }}</span>
                        <p class="stats-label">Total Keys</p>
                        <i class="bi bi-key stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['active_keys']) }}</span>
                        <p class="stats-label">Active Keys</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-secondary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['inactive_keys']) }}</span>
                        <p class="stats-label">Inactive Keys</p>
                        <i class="bi bi-x-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['ai_keys']) }}</span>
                        <p class="stats-label">AI Keys</p>
                        <i class="bi bi-robot stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['payment_keys']) }}</span>
                        <p class="stats-label">Payment Keys</p>
                        <i class="bi bi-credit-card stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['storage_keys']) }}</span>
                        <p class="stats-label">Storage Keys</p>
                        <i class="bi bi-cloud stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">API Keys List</h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="service-filter">
                                    <option value="">All Services</option>
                                    <option value="ai">AI</option>
                                    <option value="payment">Payment</option>
                                    <option value="storage">Storage</option>
                                    <option value="communication">Communication</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="status-filter">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-input" placeholder="Search keys...">
                                    <button class="btn btn-outline-secondary" type="button" id="search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-md-5">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success" id="bulk-activate" disabled>
                                        <i class="bi bi-check-circle"></i> Activate
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="bulk-deactivate" disabled>
                                        <i class="bi bi-x-circle"></i> Deactivate
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="bulk-delete" disabled>
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.api-keys.export') }}" class="btn btn-outline-success">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin" id="api-keys-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Icon</th>
                                        <th>Name</th>
                                        <th>Provider</th>
                                        <th>Service</th>
                                        <th>API Key</th>
                                        <th>Status</th>
                                        <th>Rate Limit</th>
                                        <th>Fallback</th>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        function initializeDataTable() {
            if (typeof $ === 'undefined') {
                setTimeout(initializeDataTable, 100);
                return;
            }

            var table = $('#api-keys-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.api-keys.list') }}',
                    data: function(d) {
                        d.service_type = $('#service-filter').val();
                        d.status = $('#status-filter').val();
                        d.search = $('#search-input').val();
                    }
                },
                columns: [
                    {data: 'id', name: 'checkbox', orderable: false, searchable: false, render: function(data) {
                        return '<input type="checkbox" class="key-checkbox" value="' + data + '">';
                    }},
                    {data: 'service_icon', name: 'service_icon', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'provider', name: 'provider'},
                    {data: 'service_badge', name: 'service_type'},
                    {data: 'masked_key', name: 'masked_key', orderable: false, searchable: false},
                    {data: 'status_badge', name: 'is_active', orderable: false, searchable: false},
                    {data: 'rate_limit', name: 'rate_limit'},
                    {data: 'fallback_badge', name: 'is_fallback', orderable: false, searchable: false},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                order: [[2, 'asc']],
                pageLength: 25,
                responsive: false
            });
            // Expose DataTable for external handlers (e.g., row delete)
            window.apiKeysTable = table;

            $('#service-filter, #status-filter').on('change', function() {
                table.draw();
            });

            $('#search-input').on('keyup', function() {
                table.draw();
            });

            $('#select-all').on('change', function() {
                $('.key-checkbox').prop('checked', this.checked);
                toggleBulkActions();
            });

            $(document).on('change', '.key-checkbox', function() {
                toggleBulkActions();
            });

            function toggleBulkActions() {
                var checked = $('.key-checkbox:checked').length;
                $('#bulk-activate, #bulk-deactivate, #bulk-delete').prop('disabled', checked === 0);
            }

            $('#bulk-activate, #bulk-deactivate, #bulk-delete').on('click', function() {
                var action = $(this).attr('id').replace('bulk-', '');
                var ids = $('.key-checkbox:checked').map(function() { return this.value; }).get();

                if (ids.length === 0) return;

                if (confirm('Are you sure you want to ' + action + ' ' + ids.length + ' key(s)?')) {
                    $.post('{{ route('admin.api-keys.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        key_ids: ids
                    }).done(function() {
                        table.draw();
                        $('#select-all').prop('checked', false);
                        toggleBulkActions();
                    });
                }
            });
        }

        // Handle per-row actions (delete)
        $(document).on('click', '.action-btn', function(e) {
            e.preventDefault();
            var $el = $(this);
            var url = $el.data('url');
            var action = $el.data('action');
            var confirmMsg = $el.data('confirm') || 'Are you sure?';

            if (action === 'delete') {
                if (!confirm(confirmMsg)) return;

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: '{{ csrf_token() }}'
                    }
                }).done(function() {
                    if (window.apiKeysTable) {
                        window.apiKeysTable.draw(false);
                    }
                }).fail(function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete API Key';
                    alert(msg);
                });
            }
        });

        document.addEventListener('DOMContentLoaded', initializeDataTable);
    </script>
@endpush
