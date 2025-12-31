@extends('backend.admin.layouts.app')

@section('title', 'AI Quotas Management')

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
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="page-title-admin">AI Quotas Management</h1>
                    <p class="page-subtitle-admin">Manage AI usage quotas and limits</p>
                </div>
                <a href="{{ route('admin.ai-quotas.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Quota
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_quotas']) }}</span>
                        <p class="stats-label">Total Quotas</p>
                        <i class="bi bi-speedometer stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['active_quotas']) }}</span>
                        <p class="stats-label">Active Quotas</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-secondary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['inactive_quotas']) }}</span>
                        <p class="stats-label">Inactive Quotas</p>
                        <i class="bi bi-x-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['request_quotas']) }}</span>
                        <p class="stats-label">Request Quotas</p>
                        <i class="bi bi-arrow-repeat stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['token_quotas']) }}</span>
                        <p class="stats-label">Token Quotas</p>
                        <i class="bi bi-coin stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['storage_quotas']) }}</span>
                        <p class="stats-label">Storage Quotas</p>
                        <i class="bi bi-hdd stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">AI Quotas List</h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-2">
                                <select class="form-select" id="quota-type-filter">
                                    <option value="">All Types</option>
                                    <option value="request">Request</option>
                                    <option value="token">Token</option>
                                    <option value="storage">Storage</option>
                                    <option value="time">Time</option>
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
                                    <input type="text" class="form-control" id="search-input" placeholder="Search quotas...">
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
                                        <i class="bi bi-x-circle"></i> Delete
                                    </button>
                                    <a href="{{ route('admin.ai-quotas.export') }}" class="btn btn-outline-success">
                                        <i class="bi bi-download"></i> Export
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-admin" id="ai-quotas-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Icon</th>
                                        <th>Quota Name</th>
                                        <th>Role</th>
                                        <th>Quota Limit</th>
                                        <th>Status</th>
                                        <th>Overage</th>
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
function initializeDataTable() {
    if (typeof $ === 'undefined') {
        setTimeout(initializeDataTable, 100);
        return;
    }
    
    var table = $('#ai-quotas-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.ai-quotas.list') }}',
            data: function(d) {
                d.quota_type = $('#quota-type-filter').val();
                d.status = $('#status-filter').val();
                d.search = $('#search-input').val();
            }
        },
        columns: [
            {data: 'id', name: 'checkbox', orderable: false, searchable: false, render: function(data) {
                return '<input type="checkbox" class="quota-checkbox" value="' + data + '">';
            }},
            {data: 'quota_icon', name: 'quota_icon', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'role_badge', name: 'role_id'},
            {data: 'quota_display', name: 'limit_value'},
            {data: 'status_badge', name: 'is_active', orderable: false, searchable: false},
            {data: 'overage_display', name: 'overage_cost', orderable: false, searchable: false},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[2, 'asc']],
        pageLength: 25,
        responsive: false
    });

    $('#quota-type-filter, #status-filter').on('change', function() {
        table.draw();
    });

    $('#search-input').on('keyup', function() {
        table.draw();
    });

    $('#select-all').on('change', function() {
        $('.quota-checkbox').prop('checked', this.checked);
        toggleBulkActions();
    });

    $(document).on('change', '.quota-checkbox', function() {
        toggleBulkActions();
    });

    function toggleBulkActions() {
        var checked = $('.quota-checkbox:checked').length;
        $('#bulk-activate, #bulk-deactivate, #bulk-delete').prop('disabled', checked === 0);
    }

    $('#bulk-activate, #bulk-deactivate, #bulk-delete').on('click', function() {
        var action = $(this).attr('id').replace('bulk-', '');
        var ids = $('.quota-checkbox:checked').map(function() { return this.value; }).get();
        
        if (ids.length === 0) return;
        
        if (confirm('Are you sure you want to ' + action + ' ' + ids.length + ' quota(s)?')) {
            $.post('{{ route('admin.ai-quotas.bulk-action') }}', {
                _token: '{{ csrf_token() }}',
                action: action,
                quota_ids: ids
            }).done(function() {
                table.draw();
                $('#select-all').prop('checked', false);
                toggleBulkActions();
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', initializeDataTable);
</script>
@endpush