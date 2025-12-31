@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Enrolled Students</h2>
                    <p class="text-muted mb-0">Monitor your students' progress and engagement</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-info" id="debug-btn">
                        <i class="bi bi-bug"></i> Debug
                    </button>
                    <button class="btn btn-outline-secondary" id="refresh-btn">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <button class="btn btn-outline-primary" id="export-btn">
                        <i class="bi bi-download"></i> Export
                    </button>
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
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search-input" class="form-control" placeholder="Search students...">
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

    <!-- Students Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Students List</h5>
                <span class="badge bg-light text-dark" id="total-students">Total: 0</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="students-table">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">#</th>
                            <th class="fw-semibold">Student</th>
                            <th class="fw-semibold">Course</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold">Progress</th>
                            <th class="fw-semibold">Enrolled Date</th>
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
<style>
.progress {
    background-color: #e9ecef;
}
.progress-bar {
    background-color: #0d6efd;
    color: white;
    font-size: 0.75rem;
    font-weight: 600;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#students-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('instructor.students.data') }}',
            data: function(d) {
                d.course = $('#course-filter').val();
            },
            dataSrc: function(json) {
                $('#total-students').text('Total: ' + json.recordsTotal);
                return json.data;
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables error:', error, thrown);
                console.error('Response:', xhr.responseText);
                alert('Error loading data: ' + error);
            }
        },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'student_info', name: 'student_info', orderable: false, searchable: false },
            { data: 'course_title', name: 'course_title', orderable: false },
            { data: 'status', name: 'status', width: '100px' },
            { data: 'progress', name: 'progress', orderable: false, searchable: false, width: '150px' },
            { data: 'created_at', name: 'created_at', width: '120px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '100px', className: 'text-center' }
        ],
        order: [[5, 'desc']],
        pageLength: 15,
        responsive: true,
        language: {
            processing: '<div class="d-flex justify-content-center align-items-center p-4"><div class="spinner-border text-primary" role="status"></div><span class="ms-2">Loading...</span></div>',
            emptyTable: '<div class="text-center p-4"><i class="bi bi-mortarboard fs-1 text-muted d-block mb-2"></i><h5>No Students Found</h5><p class="text-muted mb-0">No students have enrolled in your courses yet. <br><small>Run the TestEnrollmentSeeder to add test data.</small></p></div>',
            loadingRecords: 'Loading students...',
            zeroRecords: 'No matching students found.'
        }
    });

    $('#course-filter').on('change', function() {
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
        $('#course-filter').val('');
        $('#search-input').val('');
        table.search('').ajax.reload();
    });

    $('#refresh-btn').on('click', function() {
        table.ajax.reload();
    });

    $('#export-btn').on('click', function() {
        // Add export functionality here
        alert('Export functionality will be implemented');
    });

    $('#debug-btn').on('click', function() {
        $.get('{{ route('instructor.students.debug') }}')
            .done(function(data) {
                console.log('Debug data:', data);
                let message = `Debug Information:\n\n`;
                message += `Instructor ID: ${data.instructor_id}\n`;
                message += `Courses Count: ${data.courses_count}\n`;
                message += `Enrollments Count: ${data.enrollments_count}\n\n`;
                message += `Check browser console for detailed data.`;
                alert(message);
            })
            .fail(function(xhr) {
                console.error('Debug error:', xhr.responseText);
                alert('Debug request failed. Check console for details.');
            });
    });
});
</script>
@endpush