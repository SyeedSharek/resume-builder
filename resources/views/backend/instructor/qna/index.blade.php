@extends('backend.instructor.layouts.app')

@section('title', 'Q&A Forum')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-chat-dots text-primary me-2"></i>Q&A Forum
                    </h1>
                    <p class="text-muted mb-0">Manage student questions and discussions</p>
                </div>
                <div>
                    <button class="btn btn-outline-info" id="debug-btn">
                        <i class="bi bi-bug"></i> Debug
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Open Questions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="openCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-question-circle-fill fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Resolved</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="resolvedCount">0</div>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pinned</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="pinnedCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-pin-fill fa-2x text-warning"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Discussions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-chat-square-text-fill fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Q&A Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-table me-1"></i>Discussion Threads
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="qnaTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Lesson</th>
                            <th>Replies</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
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
    const table = $('#qnaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("instructor.qna.data") }}',
            type: 'GET',
            error: function(xhr, error, thrown) {
                console.error('DataTables error:', error, thrown);
                console.error('Response:', xhr.responseText);
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'student_name', name: 'user.name' },
            { data: 'course_title', name: 'course.title' },
            { data: 'lesson_title', name: 'lesson.title' },
            { data: 'replies_count', name: 'replies_count', orderable: false },
            { data: 'status', name: 'is_resolved', orderable: false },
            { data: 'views', name: 'views' },
            { data: 'created_date', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[8, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No discussions found. Students haven't posted any questions yet.",
            zeroRecords: "No matching discussions found"
        },
        drawCallback: function(settings) {
            updateStatistics();
        }
    });

    // Update statistics
    function updateStatistics() {
        $.get('{{ route("instructor.qna.data") }}', function(data) {
            let open = 0, resolved = 0, pinned = 0, total = 0;
            
            data.data.forEach(function(discussion) {
                total++;
                if (discussion.status.includes('success')) resolved++;
                else if (discussion.status.includes('warning')) pinned++;
                else if (discussion.status.includes('primary')) open++;
            });
            
            $('#openCount').text(open);
            $('#resolvedCount').text(resolved);
            $('#pinnedCount').text(pinned);
            $('#totalCount').text(total);
        });
    }
    
    // Debug button
    $('#debug-btn').on('click', function() {
        $.get('{{ route('instructor.qna.debug') }}')
            .done(function(data) {
                console.log('Debug data:', data);
                let message = `Debug Information:\n\n`;
                message += `Instructor ID: ${data.instructor_id}\n`;
                message += `Courses Count: ${data.instructor_courses_count}\n`;
                message += `Total Discussions: ${data.total_discussions}\n`;
                message += `Instructor Discussions: ${data.instructor_discussions_count}\n\n`;
                message += `Check browser console for detailed data.`;
                alert(message);
            })
            .fail(function(xhr) {
                console.error('Debug error:', xhr.responseText);
                alert('Debug request failed. Check console for details.');
            });
    });
});

// Mark discussion as resolved
function markResolved(id) {
    if (confirm('Mark this discussion as resolved?')) {
        $.ajax({
            url: `/instructor/qna/${id}`,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                resolve: true
            },
            success: function(response) {
                if (response.success) {
                    $('#qnaTable').DataTable().ajax.reload();
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Error updating discussion');
            }
        });
    }
}

// Delete discussion
function deleteDiscussion(id) {
    if (confirm('Are you sure you want to delete this discussion?')) {
        $.ajax({
            url: `/instructor/qna/${id}`,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#qnaTable').DataTable().ajax.reload();
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Error deleting discussion');
            }
        });
    }
}
</script>
@endpush