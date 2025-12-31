@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Course Lessons</h2>
                    <p class="text-muted mb-0">Create and manage your course lesson content</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" id="refresh-btn">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <a href="{{ route('instructor.lessons.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Lesson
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
                    <label class="form-label fw-semibold">Course Filter</label>
                    <select id="course-filter" class="form-select">
                        <option value="">All Courses</option>
                        @foreach($courses ?? [] as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Chapter Filter</label>
                    <select id="chapter-filter" class="form-select">
                        <option value="">All Chapters</option>
                        @foreach($chapters ?? [] as $chapter)
                            <option value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="status-filter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search-input" class="form-control" placeholder="Search lessons...">
                    </div>
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button class="btn btn-outline-secondary" id="clear-filters">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lessons Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Lessons List</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark" id="total-lessons">Total: 0</span>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="auto-refresh">
                        <label class="form-check-label" for="auto-refresh">Auto Refresh</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="lessons-table">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">#</th>
                            <th class="fw-semibold">Lesson</th>
                            <th class="fw-semibold">Course</th>
                            <th class="fw-semibold">Chapter</th>
                            <th class="fw-semibold">Order</th>
                            <th class="fw-semibold">Duration</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold">Type</th>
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
<style>
.lesson-title {
    font-weight: 600;
    color: #333;
}
.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#lessons-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('instructor.lessons.data') }}',
            type: 'GET',
            data: function(d) {
                d.course = $('#course-filter').val();
                d.chapter = $('#chapter-filter').val();
                d.status = $('#status-filter').val();
            },
            dataSrc: function(json) {
                $('#total-lessons').text('Total: ' + json.recordsTotal);
                return json.data;
            },
            error: function(xhr, error, code) {
                console.log('Ajax error:', xhr.responseText);
                $('#lessons-table_processing').hide();
                $('#lessons-table tbody').html(
                    '<tr><td colspan="10" class="text-center text-danger p-4">' +
                    '<i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>' +
                    '<h5>Error Loading Data</h5>' +
                    '<p class="mb-0">Status: ' + xhr.status + '</p>' +
                    '</td></tr>'
                );
            }
        },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'title', name: 'title', className: 'lesson-title' },
            { data: 'course_title', name: 'course_title', orderable: false, searchable: false },
            { data: 'chapter_title', name: 'chapter_title', orderable: false, searchable: false },
            { data: 'order', name: 'order', width: '80px', className: 'text-center' },
            { data: 'video_duration', name: 'video_duration', width: '100px', className: 'text-center' },
            { data: 'is_published', name: 'is_published', orderable: false, searchable: false, width: '100px' },
            { data: 'is_free', name: 'is_free', orderable: false, searchable: false, width: '80px' },
            { data: 'created_at', name: 'created_at', width: '120px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '150px', className: 'text-center' }
        ],
        order: [[4, 'asc'], [0, 'desc']],
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        responsive: true,
        language: {
            processing: '<div class="d-flex justify-content-center align-items-center p-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><span class="ms-2">Loading lessons...</span></div>',
            emptyTable: '<div class="text-center p-4"><i class="bi bi-play-circle fs-1 text-muted d-block mb-2"></i><h5>No Lessons Found</h5><p class="text-muted mb-0">Start by creating your first lesson!</p></div>',
            zeroRecords: '<div class="text-center p-4"><i class="bi bi-search fs-1 text-muted d-block mb-2"></i><h5>No Matching Lessons</h5><p class="text-muted mb-0">Try adjusting your search or filters.</p></div>',
            lengthMenu: "Show _MENU_ lessons",
            info: "Showing _START_ to _END_ of _TOTAL_ lessons",
            paginate: {
                previous: '<i class="bi bi-chevron-left"></i>',
                next: '<i class="bi bi-chevron-right"></i>'
            }
        }
    });

    // Filter handlers
    $('#course-filter, #chapter-filter, #status-filter').on('change', function() {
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
        $('#course-filter, #chapter-filter, #status-filter').val('');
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

    // Delete confirmation
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const lessonName = $(this).data('lesson-name');
        
        if (confirm(`Are you sure you want to delete "${lessonName}"?\n\nThis action cannot be undone.`)) {
            form.submit();
        }
    });
});
</script>
@endpush