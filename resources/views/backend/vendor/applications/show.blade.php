@extends('backend.vendor.layouts.app')

@section('title', 'Application Details')
@section('page-title', 'Application Details')

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">Application Details </h1>
                        <p class="text-muted mb-0">Review candidate application and take action</p>
                    </div>
                    <a href="{{ route('vendor.applications.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Applications
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Application Overview -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-person-circle me-2"></i>Candidate Information
                        </h6>
                        <span
                            class="badge bg-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'shortlisted' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'info')) }} fs-6">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary">{{ $application->user->name }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-envelope me-2"></i>{{ $application->user->email }}
                                </p>
                                @if ($application->user->profile?->phone)
                                    <p class="text-muted mb-2">
                                        <i class="bi bi-telephone me-2"></i>{{ $application->user->profile->phone }}
                                    </p>
                                @endif
                                @if ($application->user->profile?->location)
                                    <p class="text-muted mb-2">
                                        <i class="bi bi-geo-alt me-2"></i>{{ $application->user->profile->location }}
                                    </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="text-end">
                                    <p class="mb-1"><strong>Applied:</strong>
                                        {{ $application->created_at->format('M d, Y') }}</p>
                                    <p class="mb-1"><strong>Last Updated:</strong>
                                        {{ $application->updated_at->format('M d, Y') }}</p>
                                    @if ($application->user->profile?->experience_years)
                                        <p class="mb-1"><strong>Experience:</strong>
                                            {{ $application->user->profile->experience_years }} years</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Details -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-briefcase me-2"></i>Job Position
                        </h6>
                    </div>
                    <div class="card-body">
                        <h5 class="text-dark">{{ $application->jobListing->title }}</h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-building me-2"></i>{{ $application->jobListing->company->name ?? 'Company' }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt me-2"></i>{{ $application->jobListing->location }}
                        </p>
                        @if ($application->jobListing->salary_min && $application->jobListing->salary_max)
                            <p class="text-muted mb-2">
                                <i
                                    class="bi bi-currency-dollar me-2"></i>${{ number_format($application->jobListing->salary_min) }}
                                - ${{ number_format($application->jobListing->salary_max) }}
                            </p>
                        @endif
                        <div class="mt-3">
                            <span
                                class="badge bg-primary me-2">{{ $application->jobListing->work_type ?? 'Full-time' }}</span>
                            <span class="badge bg-secondary">{{ $application->jobListing->category ?? 'General' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Resume Preview -->
                @if ($application->resume)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="bi bi-file-earmark-text me-2"></i>Resume
                            </h6>
                            <a href="{{ route('vendor.applications.download-resume', $application->id) }}"
                                class="btn btn-sm btn-outline-primary" onclick="downloadResume(event)">
                                <i class="bi bi-download me-1"></i>Download
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Template:</strong> {{ $application->resume->template ?? 'Default' }}</p>
                                    <p><strong>Created:</strong> {{ $application->resume->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Last Updated:</strong>
                                        {{ $application->resume->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                            @if ($application->resume->summary)
                                <div class="mt-3">
                                    <h6>Professional Summary:</h6>
                                    <p class="text-muted">{{ Str::limit($application->resume->summary, 200) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Cover Letter -->
                @if ($application->coverLetter)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="bi bi-file-earmark-text me-2"></i>Cover Letter
                            </h6>
                        </div>
                        <div class="card-body">
                            <p>{{ $application->coverLetter->content ?? 'Cover letter content not available.' }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-gear me-2"></i>Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if ($application->status !== 'shortlisted')
                                <button class="btn btn-success" onclick="updateStatus('shortlisted')">
                                    <i class="bi bi-check-circle me-2"></i>Shortlist Candidate
                                </button>
                            @endif

                            @if ($application->status === 'shortlisted')
                                <button class="btn btn-info" onclick="updateStatus('hired')">
                                    <i class="bi bi-person-check me-2"></i>Hire Candidate
                                </button>
                            @endif

                            @if ($application->status !== 'rejected')
                                <button class="btn btn-danger" onclick="updateStatus('rejected')">
                                    <i class="bi bi-x-circle me-2"></i>Reject Application
                                </button>
                            @endif

                            <button class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#scheduleInterviewModal">
                                <i class="bi bi-calendar-event me-2"></i>Schedule Interview
                            </button>

                            <button class="btn btn-outline-secondary" data-bs-toggle="modal"
                                data-bs-target="#sendMessageModal">
                                <i class="bi bi-chat-dots me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Application Timeline -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-clock-history me-2"></i>Timeline
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Application Submitted</h6>
                                    <small
                                        class="text-muted">{{ $application->created_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>

                            @if ($application->status !== 'pending')
                                <div class="timeline-item">
                                    <div
                                        class="timeline-marker bg-{{ $application->status === 'shortlisted' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'info') }}">
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Status: {{ ucfirst($application->status) }}</h6>
                                        <small
                                            class="text-muted">{{ $application->updated_at->format('M d, Y g:i A') }}</small>
                                    </div>
                                </div>
                            @endif

                            @if ($application->interviews->count() > 0)
                                @foreach ($application->interviews as $interview)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-warning"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Interview Scheduled</h6>
                                            <small
                                                class="text-muted">{{ $interview->scheduled_at->format('M d, Y g:i A') }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleInterviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Schedule Interview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="scheduleInterviewForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="interview_date" class="form-label">Interview Date</label>
                            <input type="date" class="form-control" id="interview_date" name="interview_date"
                                required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label for="interview_time" class="form-label">Interview Time</label>
                            <input type="time" class="form-control" id="interview_time" name="interview_time"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="interview_type" class="form-label">Interview Type</label>
                            <select class="form-select" id="interview_type" name="interview_type" required>
                                <option value="">Select Type</option>
                                <option value="phone">Phone Interview</option>
                                <option value="video">Video Interview</option>
                                <option value="in-person">In-Person Interview</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500"></textarea>
                            <div class="form-text">Additional notes or instructions for the interview.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Schedule Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Send Message Modal -->
    <div class="modal fade" id="sendMessageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Send Message to {{ $application->user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="sendMessageForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required
                                maxlength="255" placeholder="Enter message subject">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required maxlength="1000"
                                placeholder="Type your message here..."></textarea>
                            <div class="form-text">Maximum 1000 characters.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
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

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e3e6f0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #e3e6f0;
        }

        .timeline-content h6 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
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
        function updateStatus(status) {
            Swal.fire({
                title: 'Are you sure?',
                text: `Change application status to ${status}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, update it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('vendor.applications.update', $application->id) }}',
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: status
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Updated!', response.message, 'success').then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        }

        function downloadResume(event) {
            event.preventDefault();
            const url = event.target.closest('a').href;

            Swal.fire({
                title: 'Download Resume',
                text: 'Do you want to download this candidate\'s resume?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, download it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(url, '_blank');
                    Swal.fire('Success!', 'Resume download started.', 'success');
                }
            });
        }

        // Schedule Interview Form Handler
        $(document).ready(function() {
            $('#scheduleInterviewForm').on('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');

                const formData = {
                    _token: '{{ csrf_token() }}',
                    interview_date: $('#interview_date').val(),
                    interview_time: $('#interview_time').val(),
                    interview_type: $('#interview_type').val(),
                    notes: $('#notes').val()
                };

                console.log('Form data:', formData);

                $.ajax({
                    url: '{{ route('vendor.applications.schedule-interview', $application->id) }}',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        console.log('Sending request...');
                    },
                    success: function(response) {
                        console.log('Success response:', response);
                        if (response.success) {
                            // Modal instance বের করা
                            var modalEl = document.getElementById('scheduleInterviewModal');
                            var modal = bootstrap.Modal.getInstance(modalEl);

                            // যদি modal instance না থাকে, নতুন বানিয়ে hide করা
                            if (!modal) {
                                modal = new bootstrap.Modal(modalEl);
                            }
                            modal.hide();

                            // Form reset
                            $('#scheduleInterviewForm')[0].reset();

                            // Success message
                            Swal.fire('Success!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },

                    error: function(xhr) {
                        console.log('Error response:', xhr);
                        const errors = xhr.responseJSON?.errors;
                        let errorMessage = 'Please check your input and try again.';

                        if (errors) {
                            errorMessage = Object.values(errors).flat().join('\n');
                        }

                        Swal.fire('Error!', errorMessage, 'error');
                    }
                });
            });
        });

        // Send Message Form Handler
        $(document).ready(function() {
            $('#sendMessageForm').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    _token: '{{ csrf_token() }}',
                    subject: $('#subject').val(),
                    message: $('#message').val()
                };

                $.ajax({
                    url: '{{ route('vendor.applications.send-message', $application->id) }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('#sendMessageModal').modal('hide');
                            $('#sendMessageForm')[0].reset();
                            Swal.fire('Success!', response.message, 'success');
                        }
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        let errorMessage = 'Please check your input and try again.';

                        if (errors) {
                            errorMessage = Object.values(errors).flat().join('\n');
                        }

                        Swal.fire('Error!', errorMessage, 'error');
                    }
                });
            });
        });

        // Character counter for message textarea
        $(document).ready(function() {
            $('#message').on('input', function() {
                const maxLength = 1000;
                const currentLength = $(this).val().length;
                const remaining = maxLength - currentLength;

                $(this).siblings('.form-text').text(
                    `${remaining} characters remaining (${currentLength}/${maxLength})`);

                if (remaining < 50) {
                    $(this).siblings('.form-text').addClass('text-warning');
                } else {
                    $(this).siblings('.form-text').removeClass('text-warning');
                }
            });
        });
    </script>
@endpush
