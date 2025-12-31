@extends('backend.vendor.layouts.app')

@section('title', 'Candidate Profile')
@section('page-title', 'Candidate Profile')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Candidate Profile</h1>
                    <p class="text-muted mb-0">Comprehensive candidate information and application history</p>
                </div>
                <a href="{{ route('vendor.candidates.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Candidates
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Candidate Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-person-circle me-2"></i>Personal Information
                    </h6>
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle me-1"></i>Active Candidate
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="text-primary mb-3">{{ $candidate->name }}</h4>
                            <p class="mb-2">
                                <i class="bi bi-envelope me-2 text-muted"></i>
                                <strong>Email:</strong> {{ $candidate->email }}
                            </p>
                            @if($candidate->profile?->phone)
                            <p class="mb-2">
                                <i class="bi bi-telephone me-2 text-muted"></i>
                                <strong>Phone:</strong> {{ $candidate->profile->phone }}
                            </p>
                            @endif
                            @if($candidate->profile?->location)
                            <p class="mb-2">
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                <strong>Location:</strong> {{ $candidate->profile->location }}
                            </p>
                            @endif
                            @if($candidate->profile?->website)
                            <p class="mb-2">
                                <i class="bi bi-globe me-2 text-muted"></i>
                                <strong>Website:</strong>
                                <a href="{{ $candidate->profile->website }}" target="_blank" class="text-primary">
                                    {{ $candidate->profile->website }}
                                </a>
                            </p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="text-end">
                                @if($candidate->profile?->experience_years)
                                <p class="mb-2"><strong>Experience:</strong> {{ $candidate->profile->experience_years }} years</p>
                                @endif
                                @if($candidate->profile?->current_position)
                                <p class="mb-2"><strong>Current Position:</strong> {{ $candidate->profile->current_position }}</p>
                                @endif
                                @if($candidate->profile?->current_company)
                                <p class="mb-2"><strong>Current Company:</strong> {{ $candidate->profile->current_company }}</p>
                                @endif
                                <p class="mb-2"><strong>Member Since:</strong> {{ $candidate->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($candidate->profile?->bio)
                    <hr>
                    <div class="mt-3">
                        <h6 class="text-dark">Professional Summary</h6>
                        <p class="text-muted">{{ $candidate->profile->bio }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Application History -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-briefcase me-2"></i>Application History
                    </h6>
                </div>
                <div class="card-body">
                    @if($applications->count() > 0)
                        @foreach($applications as $application)
                        <div class="application-item border-bottom pb-3 mb-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="text-dark mb-1">{{ $application->jobListing->title }}</h6>
                                    <p class="text-muted mb-2">
                                        <i class="bi bi-calendar me-1"></i>Applied on {{ $application->created_at->format('M d, Y') }}
                                    </p>
                                    @if($application->interviews->count() > 0)
                                    <p class="text-info mb-0">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $application->interviews->count() }} interview(s) scheduled
                                    </p>
                                    @endif
                                </div>
                                <div class="col-md-4 text-end">
                                    @php
                                        $colors = ['pending' => 'warning', 'reviewed' => 'info', 'shortlisted' => 'success', 'rejected' => 'danger', 'hired' => 'primary'];
                                    @endphp
                                    <span class="badge bg-{{ $colors[$application->status] ?? 'secondary' }} mb-2">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                    <br>
                                    <a href="{{ route('vendor.applications.show', $application->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <p class="text-muted mt-2">No applications found for this candidate</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Skills & Qualifications -->
            @if($candidate->profile?->skills)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-gear me-2"></i>Skills & Qualifications
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach(json_decode($candidate->profile->skills, true) ?? [] as $skill)
                        <div class="col-md-4 mb-2">
                            <span class="badge bg-light text-dark border">{{ $skill }}</span>
                        </div>
                        @endforeach
                    </div>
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
                        <button class="btn btn-success" onclick="shortlistCandidate()">
                            <i class="bi bi-star me-2"></i>Shortlist Candidate
                        </button>

                        <button class="btn btn-info" onclick="scheduleInterview()">
                            <i class="bi bi-calendar-event me-2"></i>Schedule Interview
                        </button>

                        <button class="btn btn-primary" onclick="sendMessage()">
                            <i class="bi bi-chat-dots me-2"></i>Send Message
                        </button>

                        <button class="btn btn-outline-secondary" onclick="downloadResume()">
                            <i class="bi bi-download me-2"></i>Download Resume
                        </button>

                        <button class="btn btn-outline-warning" onclick="addNotes()">
                            <i class="bi bi-sticky me-2"></i>Add Notes
                        </button>

                        <button class="btn btn-outline-danger" onclick="rejectCandidate()">
                            <i class="bi bi-x-circle me-2"></i>Reject Candidate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Application Statistics -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-graph-up me-2"></i>Application Stats
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ $applications->count() }}</h4>
                                <small class="text-muted">Total Applications</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">{{ $applications->where('status', 'shortlisted')->count() }}</h4>
                            <small class="text-muted">Shortlisted</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-info">{{ $applications->sum(fn($app) => $app->interviews->count()) }}</h4>
                            <small class="text-muted">Interviews</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">{{ $applications->where('status', 'hired')->count() }}</h4>
                            <small class="text-muted">Hired</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-clock-history me-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($applications->take(3) as $application)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Applied for {{ $application->jobListing->title }}</h6>
                                <small class="text-muted">{{ $application->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS (optional if you're using it) -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
.application-item:last-child {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}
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
.badge {
    font-size: 0.75em;
    padding: 0.5em 0.75em;
}
</style>
@endpush

@push('scripts')
<script>
function shortlistCandidate() {
    Swal.fire({
        title: 'Shortlist Candidate?',
        text: 'This will shortlist all pending applications for this candidate.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, shortlist!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.candidates.shortlist", $candidate->id) }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Warning!', response.message, 'warning');
                    }
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseJSON);
                    const message = xhr.responseJSON?.message || 'Something went wrong.';
                    Swal.fire('Error!', message, 'error');
                }
            });
        }
    });
}

function scheduleInterview() {
    Swal.fire({
        title: 'Schedule Interview',
        html: `
            <div class="text-start">
                <div class="mb-3">
                    <label class="form-label">Select Application:</label>
                    <select id="applicationId" class="form-select">
                        @foreach($applications->where('status', '!=', 'rejected') as $app)
                            <option value="{{ $app->id }}">{{ $app->jobListing->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date & Time:</label>
                    <input type="datetime-local" id="interviewDate" class="form-control" min="{{ date('Y-m-d\TH:i') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Location/Platform:</label>
                    <input type="text" id="interviewLocation" class="form-control" placeholder="Office or Video call link">
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Schedule',
        preConfirm: () => {
            const appId = document.getElementById('applicationId').value;
            const date = document.getElementById('interviewDate').value;
            const location = document.getElementById('interviewLocation').value;

            if (!appId || !date || !location) {
                Swal.showValidationMessage('Please fill all fields');
                return false;
            }

            return { appId, date, location };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const { appId, date, location } = result.value;

            $.ajax({
                url: `/recruiter/applications/${appId}/schedule-interview`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    interview_date: date.split('T')[0],
                    interview_time: date.split('T')[1],
                    interview_type: 'video',
                    notes: `Interview scheduled for ${location}`
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', 'Interview scheduled successfully!', 'success');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to schedule interview.', 'error');
                }
            });
        }
    });
}

function sendMessage() {
    Swal.fire({
        title: 'Send Message to {{ $candidate->name }}',
        html: `
            <div class="text-start">
                <div class="mb-3">
                    <label class="form-label">Subject:</label>
                    <input type="text" id="messageSubject" class="form-control" placeholder="Enter subject">
                </div>
                <div class="mb-3">
                    <label class="form-label">Message:</label>
                    <textarea id="messageContent" class="form-control" rows="5" placeholder="Type your message here..."></textarea>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Send Message',
        preConfirm: () => {
            const subject = document.getElementById('messageSubject').value;
            const message = document.getElementById('messageContent').value;

            if (!subject || !message) {
                Swal.showValidationMessage('Please fill all fields');
                return false;
            }

            return { subject, message };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const { subject, message } = result.value;

            $.ajax({
                url: '{{ route("vendor.candidates.send-message", $candidate->id) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    subject: subject,
                    message: message
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to send message.', 'error');
                }
            });
        }
    });
}

function downloadResume() {
    Swal.fire({
        title: 'Download Resume',
        text: 'Do you want to download this candidate\'s resume?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, download!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('{{ route("vendor.candidates.download-resume", $candidate->id) }}', '_blank');
            Swal.fire('Success!', 'Resume download started.', 'success');
        }
    });
}

function addNotes() {
    Swal.fire({
        title: 'Add Candidate Notes',
        html: `
            <div class="text-start">
                <textarea id="candidateNotes" class="form-control" rows="5" placeholder="Add your notes about this candidate..."></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Save Notes',
        preConfirm: () => {
            const notes = document.getElementById('candidateNotes').value;
            if (!notes) {
                Swal.showValidationMessage('Please enter some notes');
                return false;
            }
            return notes;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success!', 'Notes saved successfully!', 'success');
        }
    });
}

function rejectCandidate() {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This will reject the candidate for all active applications!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, reject!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.candidates.reject", $candidate->id) }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Rejected!', response.message, 'success').then(() => {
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
</script>
@endpush
