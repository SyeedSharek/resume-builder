@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Course Assignments</h2>
                    <p class="text-muted mb-0">Create and manage assignments for your courses</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" id="refresh-btn">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <a href="{{ route('instructor.assignments.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Assignment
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

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Course Filter</label>
                    <select id="course-filter" class="form-select">
                        <option value="">All Courses</option>
                        @foreach($courses ?? [] as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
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
                        <input type="text" id="search-input" class="form-control" placeholder="Search assignments...">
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

    <!-- Assignments Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Assignments List</h5>
                <span class="badge bg-light text-dark" id="total-assignments">Total: 0</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="assignments-table">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">#</th>
                            <th class="fw-semibold">Assignment</th>
                            <th class="fw-semibold">Course</th>
                            <th class="fw-semibold">Lesson</th>
                            <th class="fw-semibold">Max Score</th>
                            <th class="fw-semibold">Due Date</th>
                            <th class="fw-semibold">Submissions</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#assignments-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('instructor.assignments.data') }}',
            data: function(d) {
                d.course = $('#course-filter').val();
                d.status = $('#status-filter').val();
            },
            dataSrc: function(json) {
                $('#total-assignments').text('Total: ' + json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'title', name: 'title' },
            { data: 'course_title', name: 'course_title', orderable: false },
            { data: 'lesson_title', name: 'lesson_title', orderable: false },
            { data: 'max_score', name: 'max_score', width: '100px', className: 'text-center' },
            { data: 'due_date', name: 'due_date', width: '120px' },
            { data: 'submissions_count', name: 'submissions_count', width: '100px', className: 'text-center' },
            { data: 'is_published', name: 'is_published', orderable: false, width: '100px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '150px', className: 'text-center' }
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        responsive: true,
        language: {
            processing: '<div class="d-flex justify-content-center align-items-center p-4"><div class="spinner-border text-primary" role="status"></div><span class="ms-2">Loading...</span></div>',
            emptyTable: '<div class="text-center p-4"><i class="bi bi-file-earmark-text fs-1 text-muted d-block mb-2"></i><h5>No Assignments Found</h5><p class="text-muted mb-0">Create your first assignment!</p></div>'
        }
    });

    $('#course-filter, #status-filter').on('change', function() {
        table.ajax.reload();
    });

    let searchTimeout;
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            table.search(this.value).draw();
        }, 300);
    });

    $('#clear-filters').on('click', function() {
        $('#course-filter, #status-filter').val('');
        $('#search-input').val('');
        table.search('').ajax.reload();
    });

    $('#refresh-btn').on('click', function() {
        table.ajax.reload();
    });

    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const assignmentName = $(this).data('assignment-name');
        
        if (confirm(`Are you sure you want to delete "${assignmentName}"?\n\nThis action cannot be undone.`)) {
            form.submit();
        }
    });
});
</script>
@endpush