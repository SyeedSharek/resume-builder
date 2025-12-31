@extends('backend.vendor.layouts.app')

@section('title', 'Interview Details')
@section('page-title', 'Interview Details')

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Interview Details</h1>
                        <p class="text-muted mb-0">Comprehensive interview information and management</p>
                    </div>
                    <a href="{{ route('vendor.interviews.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Interviews
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Interview Status Card -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-calendar-event me-2"></i>Interview Status
                        </h6>
                        @php
                            $now = now();
                            $scheduledAt = $interview->scheduled_at;

                            if ($scheduledAt->isToday()) {
                                $status = 'Today';
                                $color = 'warning';
                                $icon = 'calendar-day';
                            } elseif ($scheduledAt->isFuture()) {
                                $status = 'Upcoming';
                                $color = 'info';
                                $icon = 'clock';
                            } else {
                                $status = 'Past';
                                $color = 'secondary';
                                $icon = 'check-circle';
                            }
                        @endphp
                        <span class="badge bg-{{ $color }} fs-6">
                            <i class="bi bi-{{ $icon }} me-1"></i>{{ $status }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="interview-info">
                                    <h5 class="text-primary mb-3">{{ $scheduledAt->format('l, F j, Y') }}</h5>
                                    <p class="mb-2">
                                        <i class="bi bi-clock me-2 text-muted"></i>
                                        <strong>Time:</strong> {{ $scheduledAt->format('g:i A') }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="bi bi-geo-alt me-2 text-muted"></i>
                                        <strong>Location:</strong> {{ $interview->location }}
                                    </p>
                                    @if ($interview->meeting_link)
                                        <p class="mb-2">
                                            <i class="bi bi-camera-video me-2 text-muted"></i>
                                            <strong>Meeting Link:</strong>
                                            <a href="{{ $interview->meeting_link }}" target="_blank" class="text-primary">
                                                {{ ucfirst($interview->meeting_platform) }} Meeting
                                                <i class="bi bi-box-arrow-up-right ms-1"></i>
                                            </a>
                                        </p>
                                    @endif
                                    @if ($scheduledAt->isFuture())
                                        <p class="mb-0">
                                            <i class="bi bi-hourglass-split me-2 text-muted"></i>
                                            <strong>Time Remaining:</strong>
                                            <span class="text-info">{{ $scheduledAt->diffForHumans() }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-end">
                                    @if ($scheduledAt->isToday())
                                        <div class="alert alert-warning mb-3">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <strong>Interview Today!</strong><br>
                                            Don't forget to prepare and join on time.
                                        </div>
                                    @endif

                                    @if ($scheduledAt->isFuture())
                                        <div class="countdown-timer">
                                            <h6 class="text-muted">Countdown</h6>
                                            <div id="countdown" class="h4 text-primary"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Candidate Information -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-person-circle me-2"></i>Candidate Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-dark">{{ $interview->jobApplication->user->name }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-envelope me-2"></i>{{ $interview->jobApplication->user->email }}
                                </p>
                                @if ($interview->jobApplication->user->profile?->phone)
                                    <p class="text-muted mb-2">
                                        <i
                                            class="bi bi-telephone me-2"></i>{{ $interview->jobApplication->user->profile->phone }}
                                    </p>
                                @endif
                                @if ($interview->jobApplication->user->profile?->location)
                                    <p class="text-muted mb-2">
                                        <i
                                            class="bi bi-geo-alt me-2"></i>{{ $interview->jobApplication->user->profile->location }}
                                    </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="text-end">
                                    <p class="mb-1"><strong>Applied:</strong>
                                        {{ $interview->jobApplication->created_at->format('M d, Y') }}</p>
                                    @if ($interview->jobApplication->user->profile?->experience_years)
                                        <p class="mb-1"><strong>Experience:</strong>
                                            {{ $interview->jobApplication->user->profile->experience_years }} years</p>
                                    @endif
                                    <div class="mt-3">
                                        <a href="{{ route('vendor.applications.show', $interview->jobApplication->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark-text me-1"></i>View Application
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Position Details -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-briefcase me-2"></i>Job Position
                        </h6>
                    </div>
                    <div class="card-body">
                        <h5 class="text-dark">{{ $interview->jobApplication->jobListing->title }}</h5>
                        <p class="text-muted mb-2">
                            <i
                                class="bi bi-building me-2"></i>{{ $interview->jobApplication->jobListing->company->name ?? 'Company' }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt me-2"></i>{{ $interview->jobApplication->jobListing->location }}
                        </p>
                        @if ($interview->jobApplication->jobListing->salary_min && $interview->jobApplication->jobListing->salary_max)
                            <p class="text-muted mb-2">
                                <i
                                    class="bi bi-currency-dollar me-2"></i>${{ number_format($interview->jobApplication->jobListing->salary_min) }}
                                - ${{ number_format($interview->jobApplication->jobListing->salary_max) }}
                            </p>
                        @endif
                        <div class="mt-3">
                            <span
                                class="badge bg-primary me-2">{{ $interview->jobApplication->jobListing->work_type ?? 'Full-time' }}</span>
                            <span
                                class="badge bg-secondary">{{ $interview->jobApplication->jobListing->category ?? 'General' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Interview Notes -->
                @if ($interview->notes)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="bi bi-sticky me-2"></i>Interview Notes
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $interview->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-gear me-2"></i>Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if ($scheduledAt->isFuture())
                                <button class="btn btn-warning" onclick="rescheduleInterview()">
                                    <i class="bi bi-calendar-event me-2"></i>Reschedule Interview
                                </button>
                            @endif

                            <a href="{{ route('vendor.interviews.edit', $interview->id) }}" class="btn btn-success">
                                <i class="bi bi-pencil me-2"></i>Edit Details
                            </a>

                            <button class="btn btn-info" onclick="addNotes()">
                                <i class="bi bi-sticky me-2"></i>Add Notes
                            </button>

                            <button class="btn btn-outline-primary" onclick="sendReminder()">
                                <i class="bi bi-bell me-2"></i>Send Reminder
                            </button>

                            <button class="btn btn-outline-secondary" onclick="generateMeetingLink()">
                                <i class="bi bi-camera-video me-2"></i>Generate Meeting Link
                            </button>

                            <button class="btn btn-danger" onclick="cancelInterview()">
                                <i class="bi bi-x-circle me-2"></i>Cancel Interview
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Interview Checklist -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-check2-square me-2"></i>Interview Checklist
                        </h6>
                        <button class="btn btn-sm btn-outline-primary" onclick="saveChecklist()">
                            <i class="bi bi-save me-1"></i>Save
                        </button>
                    </div>
                    <div class="card-body">
                        @php
                            $checklist = $interview->checklist ?? [];
                        @endphp
                        <div class="form-check mb-2">
                            <input class="form-check-input checklist-item" type="checkbox" id="check1"
                                {{ isset($checklist['check1']) && $checklist['check1'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="check1">
                                Review candidate's resume
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input checklist-item" type="checkbox" id="check2"
                                {{ isset($checklist['check2']) && $checklist['check2'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="check2">
                                Prepare interview questions
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input checklist-item" type="checkbox" id="check3"
                                {{ isset($checklist['check3']) && $checklist['check3'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="check3">
                                Set up meeting room/link
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input checklist-item" type="checkbox" id="check4"
                                {{ isset($checklist['check4']) && $checklist['check4'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="check4">
                                Send confirmation to candidate
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input checklist-item" type="checkbox" id="check5"
                                {{ isset($checklist['check5']) && $checklist['check5'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="check5">
                                Prepare evaluation form
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-graph-up me-2"></i>Quick Stats
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h4 class="text-primary">
                                        {{ $interview->jobApplication->jobListing->jobApplications()->count() }}</h4>
                                    <small class="text-muted">Total Applications</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="text-success">
                                    {{ $interview->jobApplication->jobListing->jobApplications()->whereHas('interviews')->count() }}
                                </h4>
                                <small class="text-muted">Interviews Scheduled</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Notes Modal -->
    <div class="modal fade" id="addNotesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Interview Notes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addNotesForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="5" maxlength="1000"
                                placeholder="Add your interview notes here...">{{ $interview->notes }}</textarea>
                            <div class="form-text">Maximum 1000 characters.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Notes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reschedule Modal -->
    <div class="modal fade" id="rescheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reschedule Interview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rescheduleForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reschedule_date" class="form-label">New Date & Time</label>
                            <input type="datetime-local" class="form-control" id="reschedule_date" name="scheduled_at"
                                required min="{{ date('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-3">
                            <label for="reschedule_notes" class="form-label">Reason (Optional)</label>
                            <textarea class="form-control" id="reschedule_notes" name="notes" rows="3" maxlength="500"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Reschedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 10px;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .interview-info h5 {
            font-weight: 600;
        }

        .countdown-timer {
            text-align: center;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            color: white;
        }

        .countdown-timer h6 {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.5rem;
        }

        .countdown-timer .h4 {
            color: white;
            font-weight: bold;
        }

        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }

        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- DataTables JS (optional if you're using it) -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Countdown timer for future interviews
            @if ($scheduledAt->isFuture())
                function updateCountdown() {
                    const interviewDate = new Date('{{ $scheduledAt->toISOString() }}');
                    const now = new Date();
                    const diff = interviewDate - now;

                    if (diff > 0) {
                        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

                        $('#countdown').text(`${days}d ${hours}h ${minutes}m`);
                    } else {
                        $('#countdown').text('Interview time!');
                    }
                }

                updateCountdown();
                setInterval(updateCountdown, 60000); // Update every minute
            @endif

            // Add notes form handler

            $('#addNotesForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: 'http://resume-builder.test/recruiter/interviews/20/update-notes',
                    type: 'POST',
                    data: {
                        _token: 'gpoat2U4Dhk9a96YOubbAeuT1oiCJY5bEw7qY4vU',
                        notes: $('#notes').val()
                    },
                    success: function(response) {
                        // Hide modal (Bootstrap 5 way)
                        let modalEl = document.getElementById('addNotesModal');
                        let modal = bootstrap.Modal.getInstance(modalEl);
                        if (!modal) {
                            modal = new bootstrap.Modal(modalEl);
                        }
                        modal.hide();

                        Swal.fire('Success!', 'Notes updated successfully!', 'success').then(
                            () => {
                                location.reload();
                            });
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr.responseJSON);
                        const message = xhr.responseJSON?.message || 'Something went wrong.';
                        Swal.fire('Error!', message, 'error');
                    }
                });
            });


            // Reschedule form handler
            $('#rescheduleForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('vendor.interviews.reschedule', $interview->id) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        scheduled_at: $('#reschedule_date').val(),
                        notes: $('#reschedule_notes').val()
                    },


                    success: function(response) {
                        let modalEl = document.getElementById('rescheduleModal');
                        let modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) {
                            modal.hide();
                        }

                        Swal.fire('Success!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function() {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            });
        });



        function rescheduleInterview() {
            let modalEl = document.getElementById('rescheduleModal');
            let modal = new bootstrap.Modal(modalEl);
            modal.show();
        }


        function addNotes() {
            var modalEl = document.getElementById('addNotesModal');
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }


        function sendReminder() {
            Swal.fire({
                title: 'Send Interview Reminder?',
                text: 'This will send an email reminder to the candidate about the upcoming interview.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, send reminder!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('vendor.interviews.send-reminder', $interview->id) }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Sending...',
                                text: 'Please wait while we send the reminder email.',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Sent!', response.message, 'success');
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON?.message ||
                                'Failed to send reminder. Please try again.';
                            Swal.fire('Error!', message, 'error');
                        }
                    });
                }
            });
        }

        function generateMeetingLink() {
            Swal.fire({
                title: 'Generate Meeting Link',
                html: `
            <div class="text-start">
                <div class="mb-3">
                    <label class="form-label">Meeting Platform:</label>
                    <select id="platform" class="form-select">
                        <option value="zoom">Zoom</option>
                        <option value="teams">Microsoft Teams</option>
                        <option value="meet">Google Meet</option>
                        <option value="generic">Generic Link</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meeting Link:</label>
                    <input type="url" id="meetingLink" class="form-control" placeholder="Enter meeting link">
                </div>
            </div>
        `,
                showCancelButton: true,
                confirmButtonText: 'Save Link',
                preConfirm: () => {
                    const platform = document.getElementById('platform').value;
                    const link = document.getElementById('meetingLink').value;

                    if (!link) {
                        Swal.showValidationMessage('Please enter a meeting link');
                        return false;
                    }

                    return {
                        platform,
                        link
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const {
                        platform,
                        link
                    } = result.value;

                    // Save meeting link
                    $.ajax({
                        url: '{{ route('vendor.interviews.generate-meeting-link', $interview->id) }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            platform: platform,
                            meeting_link: link
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Success!', response.message, 'success').then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON?.errors;
                            let errorMessage = 'Failed to save meeting link.';

                            if (errors) {
                                errorMessage = Object.values(errors).flat().join('\n');
                            }

                            Swal.fire('Error!', errorMessage, 'error');
                        }
                    });
                }
            });
        }

        function cancelInterview() {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will cancel the interview permanently!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('vendor.interviews.destroy', $interview->id) }}',
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire('Cancelled!', response.message, 'success').then(() => {
                                window.location.href =
                                    '{{ route('vendor.interviews.index') }}';
                            });
                        },
                        error: function() {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        }

        function saveChecklist() {
            const checklist = {
                check1: $('#check1').is(':checked'),
                check2: $('#check2').is(':checked'),
                check3: $('#check3').is(':checked'),
                check4: $('#check4').is(':checked'),
                check5: $('#check5').is(':checked')
            };

            $.ajax({
                url: '{{ route('vendor.interviews.save-checklist', $interview->id) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    checklist: checklist
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseJSON);
                    Swal.fire('Error!', 'Failed to save checklist.', 'error');
                }
            });
        }
    </script>
@endpush
