@extends('backend.instructor.layouts.app')

@section('title', 'Progress Tracking')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-graph-up text-primary me-2"></i>Progress Tracking
                    </h1>
                    <p class="text-muted mb-0">Monitor student progress across your courses</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="completedCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle-fill fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">In Progress</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="inProgressCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock-fill fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalStudents">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people-fill fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Avg Progress</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="avgProgress">0%</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-bar-chart-fill fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-table me-1"></i>Student Progress
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="progressTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Lesson</th>
                            <th>Status</th>
                            <th>Completed Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#progressTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("instructor.progress.data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'student_name', name: 'user.name' },
            { data: 'course_title', name: 'course.title' },
            { data: 'lesson_title', name: 'lesson.title' },
            { data: 'status', name: 'completed', orderable: false },
            { data: 'completed_date', name: 'updated_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[4, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class=\"spinner-border text-primary\" role=\"status\"><span class=\"visually-hidden\">Loading...</span></div>',
            emptyTable: "No progress data found",
            zeroRecords: "No matching progress records found"
        },
        drawCallback: function(settings) {
            updateStatistics();
        }
    });

    // Update statistics
    function updateStatistics() {
        $.get('{{ route("instructor.progress.data") }}', function(data) {
            let completed = 0, inProgress = 0, started = 0, total = 0, totalProgress = 0;
            
            data.data.forEach(function(progress) {
                total++;
                const percentage = parseInt(progress.progress_bar.match(/(\d+)%/)[1]);
                totalProgress += percentage;
                
                if (percentage >= 100) completed++;
                else if (percentage >= 50) inProgress++;
                else started++;
            });
            
            const avgProgress = total > 0 ? Math.round(totalProgress / total) : 0;
            
            $('#completedCount').text(completed);
            $('#inProgressCount').text(inProgress);
            $('#totalStudents').text(total);
            $('#avgProgress').text(avgProgress + '%');
        });
    }
});
</script>
@endpush