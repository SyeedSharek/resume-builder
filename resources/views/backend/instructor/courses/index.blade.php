@extends('backend.instructor.layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">My Courses</h2>
                    <p class="text-muted mb-0">Manage and organize your course content</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" id="refresh-btn">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-download"></i> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('instructor.courses.export', 'csv') }}"><i class="bi bi-file-earmark-text"></i> CSV</a></li>
                            <li><a class="dropdown-item" href="{{ route('instructor.courses.export', 'xlsx') }}"><i class="bi bi-file-earmark-excel"></i> Excel</a></li>
                            <li><a class="dropdown-item" href="{{ route('instructor.courses.export', 'pdf') }}"><i class="bi bi-file-earmark-pdf"></i> PDF</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Course
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select id="category-filter" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="status-filter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search-input" class="form-control" placeholder="Search courses...">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button class="btn btn-outline-secondary" id="clear-filters">
                            <i class="bi bi-x-circle"></i> Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Courses List</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark" id="total-courses">Total: 0</span>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="auto-refresh">
                        <label class="form-check-label" for="auto-refresh">Auto Refresh</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="courses-table">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">#</th>
                            <th class="fw-semibold">Course</th>
                            <th class="fw-semibold">Category</th>
                            <th class="fw-semibold">Level</th>
                            <th class="fw-semibold">Price</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold">Created</th>
                            <th class="fw-semibold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTables will populate this -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<style>
.course-thumbnail {
    width: 50px;
    height: 35px;
    object-fit: cover;
    border-radius: 4px;
}
.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
.action-buttons .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#courses-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('instructor.courses.data') }}',
            type: 'GET',
            data: function(d) {
                d.category = $('#category-filter').val();
                d.status = $('#status-filter').val();
            },
            dataSrc: function(json) {
                console.log('DataTables Response:', json);
                $('#total-courses').text('Total: ' + json.recordsTotal);
                return json.data;
            },
            error: function(xhr, error, code) {
                console.log('DataTables AJAX Error:', xhr.responseText);
                $('#courses-table_processing').hide();
                $('#courses-table tbody').html(
                    '<tr><td colspan="8" class="text-center text-danger p-4">' +
                    '<i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>' +
                    '<h5>Error Loading Data</h5>' +
                    '<p class="mb-0">Please refresh the page or contact support if the problem persists.</p>' +
                    '<small class="text-muted d-block mt-2">Error: ' + (xhr.responseJSON?.message || error) + '</small>' +
                    '</td></tr>'
                );
            }
        },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'title', name: 'title' },
            { data: 'category_name', name: 'category_name', orderable: false, searchable: false },
            { data: 'level', name: 'level', width: '100px' },
            { data: 'price', name: 'price', width: '100px' },
            { data: 'is_published', name: 'is_published', orderable: false, searchable: false, width: '100px' },
            { data: 'created_at', name: 'created_at', width: '120px' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, width: '150px', className: 'text-center' }
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        responsive: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
        language: {
            processing: '<div class="d-flex justify-content-center align-items-center p-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><span class="ms-2">Loading courses...</span></div>',
            emptyTable: '<div class="text-center p-4"><i class="bi bi-folder2-open fs-1 text-muted d-block mb-2"></i><h5>No Courses Found</h5><p class="text-muted mb-0">Start by creating your first course!</p></div>',
            zeroRecords: '<div class="text-center p-4"><i class="bi bi-search fs-1 text-muted d-block mb-2"></i><h5>No Matching Courses</h5><p class="text-muted mb-0">Try adjusting your search or filters.</p></div>',
            lengthMenu: "Show _MENU_ courses",
            info: "Showing _START_ to _END_ of _TOTAL_ courses",
            paginate: {
                previous: '<i class="bi bi-chevron-left"></i>',
                next: '<i class="bi bi-chevron-right"></i>'
            }
        }
    });

    // Filter handlers
    $('#category-filter, #status-filter').on('change', function() {
        table.ajax.reload();
    });

    // Search handler with debounce
    let searchTimeout;
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            table.search(this.value).draw();
        }, 300);
    });

    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#category-filter, #status-filter').val('');
        $('#search-input').val('');
        table.search('').ajax.reload();
    });

    // Refresh button
    $('#refresh-btn').on('click', function() {
        table.ajax.reload();
    });

    // Auto refresh
    let autoRefreshInterval;
    $('#auto-refresh').on('change', function() {
        if (this.checked) {
            autoRefreshInterval = setInterval(() => {
                table.ajax.reload(null, false);
            }, 30000);
        } else {
            clearInterval(autoRefreshInterval);
        }
    });

    // Delete confirmation and AJAX handling
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const courseId = $(this).data('course-id');
        const courseName = $(this).data('course-name');
        const button = $(this);
        
        if (confirm(`Are you sure you want to delete "${courseName}"?\n\nThis action cannot be undone and will permanently remove all course content.`)) {
            // Disable button and show loading
            button.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Deleting...');
            
            $.ajax({
                url: '{{ route('instructor.courses.destroy', ':id') }}'.replace(':id', courseId),
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        $('<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                          '<i class="bi bi-check-circle"></i> ' + response.message +
                          '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                          '</div>').prependTo('.container-fluid').delay(5000).fadeOut();
                        
                        // Reload table
                        table.ajax.reload();
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON?.message || 'An error occurred while deleting the course.';
                    
                    // Show error message
                    $('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                      '<i class="bi bi-exclamation-triangle"></i> ' + errorMsg +
                      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                      '</div>').prependTo('.container-fluid').delay(5000).fadeOut();
                    
                    // Re-enable button
                    button.prop('disabled', false).html('Delete');
                }
            });
        }
    });

    // Initialize Bootstrap tooltips if any exist
    if (typeof bootstrap !== 'undefined' && document.querySelectorAll('[data-bs-toggle="tooltip"]').length > 0) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
</script>
@endpush