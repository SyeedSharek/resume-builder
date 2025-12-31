@extends('backend.vendor.layouts.app')

@section('title', 'Security')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <h2 class="mb-1">Security Settings</h2>
                <p class="mb-0 opacity-75">Manage your account security</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Change Password</h5>
                </div>
                <div class="card-body">
                    <form id="passwordForm">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Login Activity</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Last login: {{ $securityData['last_login']->diffForHumans() }}</small>
                    </div>
                    @foreach($securityData['login_history'] as $login)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $login['location'] }}</div>
                            <small class="text-muted">{{ $login['ip'] }}</small>
                        </div>
                        <small class="text-muted">{{ $login['time']->diffForHumans() }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('#passwordForm').submit(function(e) {
    e.preventDefault();
    if ($('#newPassword').val() !== $('#confirmPassword').val()) {
        toastr.error('Passwords do not match');
        return;
    }
    
    $.post('{{ route("vendor.security.password") }}', {
        _token: '{{ csrf_token() }}',
        current_password: $('#currentPassword').val(),
        new_password: $('#newPassword').val(),
        new_password_confirmation: $('#confirmPassword').val()
    }, function(response) {
        toastr.success(response.message);
        $('#passwordForm')[0].reset();
    }).fail(function(xhr) {
        toastr.error(xhr.responseJSON.message);
    });
});
</script>
@endsection