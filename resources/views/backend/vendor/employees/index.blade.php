@extends('backend.vendor.layouts.app')

@section('title', 'Employees')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Employee Management</h2>
                        <p class="mb-0 opacity-75">Manage your company employees</p>
                    </div>
                    {{-- <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#employeeModal">
                        <i class="bi bi-plus-circle me-2"></i>Add Employee
                    </button> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['total'] }}</h3>
                    <p class="text-muted mb-0">Total Employees</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="bi bi-person-check fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['active'] }}</h3>
                    <p class="text-muted mb-0">Active</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-secondary mb-2">
                        <i class="bi bi-person-x fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['inactive'] }}</h3>
                    <p class="text-muted mb-0">Inactive</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="bi bi-person-plus fs-1"></i>
                    </div>
                    <h3 class="mb-1">{{ $stats['recent'] }}</h3>
                    <p class="text-muted mb-0">Recent (30 days)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status Filter</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="employeesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Joined Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="employeeForm">
                <div class="modal-body">
                    <input type="hidden" id="employeeId">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="password">
                        <small class="text-muted">Leave blank to keep current password (for updates)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let table = $('#employeesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("vendor.employees.index") }}',
            data: function(d) {
                d.status = $('#statusFilter').val();
            }
        },
        columns: [
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'status_badge', name: 'status', orderable: false},
            {data: 'created_at', name: 'created_at', render: function(data) {
                return new Date(data).toLocaleDateString();
            }},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });

    $('#statusFilter').change(function() {
        table.draw();
    });

    $('#employeeForm').submit(function(e) {
        e.preventDefault();
        let id = $('#employeeId').val();
        let url = id ? `/vendor/employees/${id}` : '{{ route("vendor.employees.store") }}';
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: {
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val(),
                status: $('#status').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#employeeModal').modal('hide');
                table.draw();
                toastr.success(response.message);
                $('#employeeForm')[0].reset();
                $('#employeeId').val('');
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                Object.keys(errors).forEach(key => {
                    toastr.error(errors[key][0]);
                });
            }
        });
    });
});

function editEmployee(id) {
    $.get(`/vendor/employees/${id}`, function(employee) {
        $('#employeeId').val(employee.id);
        $('#name').val(employee.name);
        $('#email').val(employee.email);
        $('#status').val(employee.status);
        $('#password').val('');
        $('.modal-title').text('Edit Employee');
        $('#employeeModal').modal('show');
    });
}

function deleteEmployee(id) {
    if (confirm('Are you sure you want to delete this employee?')) {
        $.ajax({
            url: `/vendor/employees/${id}`,
            method: 'DELETE',
            data: {_token: '{{ csrf_token() }}'},
            success: function(response) {
                $('#employeesTable').DataTable().draw();
                toastr.success(response.message);
            }
        });
    }
}
</script>
@endpush
