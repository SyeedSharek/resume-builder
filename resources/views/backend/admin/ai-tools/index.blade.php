@extends('backend.admin.layouts.app')

@section('title', 'AI Tools Management')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">AI Tools Management</h1>
                    <p class="page-subtitle-admin">Configure and manage AI tools and services</p>
                </div>
                <a href="{{ route('admin.ai-tools.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create AI Tool
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-primary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['total_tools']) }}</span>
                        <p class="stats-label">Total Tools</p>
                        <i class="bi bi-gear stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['active_tools']) }}</span>
                        <p class="stats-label">Active Tools</p>
                        <i class="bi bi-check-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-secondary">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['inactive_tools']) }}</span>
                        <p class="stats-label">Inactive Tools</p>
                        <i class="bi bi-x-circle stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-info">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['text_tools']) }}</span>
                        <p class="stats-label">Text Tools</p>
                        <i class="bi bi-file-text stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-success">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['image_tools']) }}</span>
                        <p class="stats-label">Image Tools</p>
                        <i class="bi bi-image stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card stats-card card-warning">
                    <div class="card-body">
                        <span class="stats-number">{{ number_format($stats['audio_tools']) }}</span>
                        <p class="stats-label">Audio Tools</p>
                        <i class="bi bi-music-note stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">AI Tools List</h4>
                    </div>
                    <div class="card-body-admin">
<div class="row g-2 align-items-end mb-3">
    <div class="col-12 col-sm-6 col-md-2">
        <select class="form-select" id="category-filter">
            <option value="">All Categories</option>
            <option value="text">Text</option>
            <option value="image">Image</option>
            <option value="audio">Audio</option>
            <option value="video">Video</option>
        </select>
    </div>

    <div class="col-12 col-sm-6 col-md-2">
        <select class="form-select" id="status-filter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <div class="col-12 col-md-3">
        <div class="input-group">
            <input type="text" class="form-control" id="search-input" placeholder="Search tools...">
            <button class="btn btn-outline-secondary" type="button" id="search-btn">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <div class="col-12 col-md-5 text-md-end">
        <div class="btn-group flex-wrap gap-1" role="group">
            <button type="button" class="btn btn-outline-success" id="bulk-activate" disabled>
                <i class="bi bi-check-circle"></i> Activate
            </button>
            <button type="button" class="btn btn-outline-warning" id="bulk-deactivate" disabled>
                <i class="bi bi-x-circle"></i> Deactivate
            </button>
            <button type="button" class="btn btn-outline-danger" id="bulk-delete" disabled>
                <i class="bi bi-trash"></i> Delete
            </button>
            <a href="{{ route('admin.ai-tools.export') }}" class="btn btn-outline-success">
                <i class="bi bi-download"></i> Export
            </a>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-admin" id="ai-tools-table">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>Icon</th>
                <th>Tool Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Provider</th>
                <th>Status</th>
                <th>Request Limit</th>
                <th>Cost</th>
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

            var table = $('#ai-tools-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.ai-tools.list') }}',
                    data: function(d) {
                        d.category = $('#category-filter').val();
                        d.status = $('#status-filter').val();
                        d.search = $('#search-input').val();
                    }
                },
                columns: [
                    {data: 'id', name: 'checkbox', orderable: false, searchable: false, render: function(data) {
                        return '<input type="checkbox" class="tool-checkbox" value="' + data + '">';
                    }},
                    {data: 'tool_icon', name: 'tool_icon', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'description', name: 'description'},
                    {data: 'category_badge', name: 'category'},
                    {data: 'provider', name: 'provider'},
                    {data: 'status_badge', name: 'is_active', orderable: false, searchable: false},
                    {data: 'request_limit', name: 'request_limit'},
                    {data: 'cost_display', name: 'cost_per_request'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                order: [[2, 'asc']],
                pageLength: 25,
                responsive: true
            });
            window.aiToolsTable = table;

            $('#category-filter, #status-filter').on('change', function() {
                table.draw();
            });

            $('#search-input').on('keyup', function() {
                table.draw();
            });

            $('#select-all').on('change', function() {
                $('.tool-checkbox').prop('checked', this.checked);
                toggleBulkActions();
            });

            $(document).on('change', '.tool-checkbox', function() {
                toggleBulkActions();
            });

            function toggleBulkActions() {
                var checked = $('.tool-checkbox:checked').length;
                $('#bulk-activate, #bulk-deactivate, #bulk-delete').prop('disabled', checked === 0);
            }

            $('#bulk-activate, #bulk-deactivate, #bulk-delete').on('click', function() {
                var action = $(this).attr('id').replace('bulk-', '');
                var ids = $('.tool-checkbox:checked').map(function() { return this.value; }).get();

                if (ids.length === 0) return;

                if (confirm('Are you sure you want to ' + action + ' ' + ids.length + ' tool(s)?')) {
                    $.post('{{ route('admin.ai-tools.bulk-action') }}', {
                        _token: '{{ csrf_token() }}',
                        action: action,
                        tool_ids: ids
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
                    if (window.aiToolsTable) {
                        window.aiToolsTable.draw(false);
                    }
                }).fail(function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete AI Tool';
                    alert(msg);
                });
            }
        });

        document.addEventListener('DOMContentLoaded', initializeDataTable);
    </script>
@endpush
