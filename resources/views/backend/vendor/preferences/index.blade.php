@extends('backend.vendor.layouts.app')

@section('title', 'Preferences')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <h2 class="mb-1">Preferences</h2>
                <p class="mb-0 opacity-75">Customize your account settings</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form id="preferencesForm">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Notifications</h5>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="emailApps" {{ $preferences['notifications']['email_applications'] ? 'checked' : '' }}>
                                    <label class="form-check-label" for="emailApps">Email for new applications</label>
                                </div>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="emailInterviews" {{ $preferences['notifications']['email_interviews'] ? 'checked' : '' }}>
                                    <label class="form-check-label" for="emailInterviews">Email for interviews</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="desktopNotifs" {{ $preferences['notifications']['desktop_notifications'] ? 'checked' : '' }}>
                                    <label class="form-check-label" for="desktopNotifs">Desktop notifications</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>Display</h5>
                                <div class="mb-3">
                                    <label class="form-label">Theme</label>
                                    <select class="form-select" id="theme">
                                        <option value="light" {{ $preferences['display']['theme'] === 'light' ? 'selected' : '' }}>Light</option>
                                        <option value="dark" {{ $preferences['display']['theme'] === 'dark' ? 'selected' : '' }}>Dark</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Language</label>
                                    <select class="form-select" id="language">
                                        <option value="en">English</option>
                                        <option value="es">Spanish</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Save Preferences</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#preferencesForm').submit(function(e) {
        e.preventDefault();
        
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: '{{ route("vendor.preferences.update") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                notifications: {
                    email_applications: $('#emailApps').is(':checked'),
                    email_interviews: $('#emailInterviews').is(':checked'),
                    desktop_notifications: $('#desktopNotifs').is(':checked')
                },
                display: {
                    theme: $('#theme').val(),
                    language: $('#language').val()
                }
            },
            success: function(response) {
                toastr.success(response.message);
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save preferences';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
                console.error(xhr.responseText);
            },
            complete: function() {
                submitBtn.prop('disabled', false).text('Save Preferences');
            }
        });
    });
});
</script>
@endpush
@endsection