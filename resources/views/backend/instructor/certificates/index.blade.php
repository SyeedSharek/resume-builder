@extends('backend.instructor.layouts.app')

@section('title', 'Certificates Management')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-award text-primary me-2"></i>Certificates Management
                    </h1>
                    <p class="text-muted mb-0">Manage course completion certificates for your students</p>
                </div>
                <a href="{{ route('instructor.certificates.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Issue Certificate
                </a>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Issued Certificates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="issuedCount">0</div>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Certificates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="pendingCount">0</div>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Certificates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-award-fill fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Revoked Certificates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="revokedCount">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle-fill fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Certificates Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-table me-1"></i>Certificates List
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="certificatesTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Certificate Number</th>
                            <th>Status</th>
                            <th>Issued Date</th>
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
    const table = $('#certificatesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("instructor.certificates.data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'student_name', name: 'user.name' },
            { data: 'course_title', name: 'course.title' },
            { data: 'certificate_number', name: 'certificate_number' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'issued_date', name: 'issued_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[5, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No certificates found",
            zeroRecords: "No matching certificates found"
        },
        drawCallback: function(settings) {
            updateStatistics();
        }
    });

    // Update statistics
    function updateStatistics() {
        $.get('{{ route("instructor.certificates.data") }}', function(data) {
            let issued = 0, pending = 0, revoked = 0, total = 0;
            
            data.data.forEach(function(cert) {
                total++;
                if (cert.status.includes('success')) issued++;
                else if (cert.status.includes('warning')) pending++;
                else if (cert.status.includes('danger')) revoked++;
            });
            
            $('#issuedCount').text(issued);
            $('#pendingCount').text(pending);
            $('#revokedCount').text(revoked);
            $('#totalCount').text(total);
        });
    }
});

// Delete certificate function
function deleteCertificate(id) {
    if (confirm('Are you sure you want to delete this certificate?')) {
        $.ajax({
            url: `/instructor/certificates/${id}`,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#certificatesTable').DataTable().ajax.reload();
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Error deleting certificate');
            }
        });
    }
}
</script>
@endpush