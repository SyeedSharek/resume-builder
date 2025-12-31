@extends('backend.vendor.layouts.app')

@section('title', 'Offer Details')
@section('page-title', 'Offer Details')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Job Offer Details</h1>
                    <p class="text-muted mb-0">Complete offer information and management</p>
                </div>
                <a href="{{ route('vendor.offers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Offers
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Offer Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-file-earmark-check me-2"></i>Offer Status
                    </h6>
                    @php
                        $colors = ['pending' => 'warning', 'accepted' => 'success', 'rejected' => 'danger', 'withdrawn' => 'secondary'];
                        $icons = ['pending' => 'clock', 'accepted' => 'check-circle', 'rejected' => 'x-circle', 'withdrawn' => 'dash-circle'];
                    @endphp
                    <span class="badge bg-{{ $colors[$offer->status] ?? 'secondary' }} fs-6">
                        <i class="bi bi-{{ $icons[$offer->status] ?? 'circle' }} me-1"></i>{{ ucfirst($offer->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-calendar-plus me-2 text-muted"></i>
                                <strong>Offer Created:</strong> {{ $offer->created_at->format('M d, Y g:i A') }}
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-calendar-event me-2 text-muted"></i>
                                <strong>Start Date:</strong> {{ $offer->start_date->format('M d, Y') }}
                            </p>
                            @if($offer->expiry_date)
                            <p class="mb-2">
                                <i class="bi bi-calendar-x me-2 text-muted"></i>
                                <strong>Expires:</strong> {{ $offer->expiry_date->format('M d, Y') }}
                                @if($offer->expiry_date->isPast() && $offer->status === 'pending')
                                    <span class="badge bg-danger ms-2">Expired</span>
                                @endif
                            </p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="text-end">
                                <h4 class="text-success mb-2">
                                    <i class="bi bi-currency-dollar"></i>{{ number_format($offer->salary) }}
                                </h4>
                                <p class="text-muted mb-0">Annual Salary</p>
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
                            <h5 class="text-dark">{{ $offer->jobApplication->user->name }}</h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-envelope me-2"></i>{{ $offer->jobApplication->user->email }}
                            </p>
                            @if($offer->jobApplication->user->profile?->phone)
                            <p class="text-muted mb-2">
                                <i class="bi bi-telephone me-2"></i>{{ $offer->jobApplication->user->profile->phone }}
                            </p>
                            @endif
                            @if($offer->jobApplication->user->profile?->location)
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt me-2"></i>{{ $offer->jobApplication->user->profile->location }}
                            </p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="text-end">
                                <p class="mb-1"><strong>Applied:</strong> {{ $offer->jobApplication->created_at->format('M d, Y') }}</p>
                                @if($offer->jobApplication->user->profile?->experience_years)
                                <p class="mb-1"><strong>Experience:</strong> {{ $offer->jobApplication->user->profile->experience_years }} years</p>
                                @endif
                                <div class="mt-3">
                                    <a href="{{ route('vendor.candidates.show', $offer->jobApplication->user->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-person me-1"></i>View Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Position -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-briefcase me-2"></i>Job Position
                    </h6>
                </div>
                <div class="card-body">
                    <h5 class="text-dark">{{ $offer->jobApplication->jobListing->title }}</h5>
                    <p class="text-muted mb-2">
                        <i class="bi bi-building me-2"></i>{{ $offer->jobApplication->jobListing->company->name ?? 'Company' }}
                    </p>
                    <p class="text-muted mb-2">
                        <i class="bi bi-geo-alt me-2"></i>{{ $offer->jobApplication->jobListing->location }}
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary me-2">{{ $offer->jobApplication->jobListing->work_type ?? 'Full-time' }}</span>
                        <span class="badge bg-secondary">{{ $offer->jobApplication->jobListing->category ?? 'General' }}</span>
                    </div>
                </div>
            </div>

            <!-- Benefits & Terms -->
            @if($offer->benefits || $offer->terms)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-gift me-2"></i>Benefits & Terms
                    </h6>
                </div>
                <div class="card-body">
                    @if($offer->benefits)
                    <div class="mb-3">
                        <h6 class="text-dark">Benefits & Perks</h6>
                        <p class="text-muted">{{ $offer->benefits }}</p>
                    </div>
                    @endif
                    
                    @if($offer->terms)
                    <div class="mb-3">
                        <h6 class="text-dark">Terms & Conditions</h6>
                        <p class="text-muted">{{ $offer->terms }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($offer->notes)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-sticky me-2"></i>Additional Notes
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $offer->notes }}</p>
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
                        @if($offer->status === 'pending')
                        <a href="{{ route('vendor.offers.edit', $offer->id) }}" class="btn btn-success">
                            <i class="bi bi-pencil me-2"></i>Edit Offer
                        </a>
                        
                        <button class="btn btn-warning" onclick="sendOfferEmail()">
                            <i class="bi bi-envelope me-2"></i>Send Offer Email
                        </button>
                        
                        <button class="btn btn-danger" onclick="withdrawOffer()">
                            <i class="bi bi-x-circle me-2"></i>Withdraw Offer
                        </button>
                        @endif
                        
                        <button class="btn btn-outline-primary" onclick="downloadOffer()">
                            <i class="bi bi-download me-2"></i>Download PDF
                        </button>
                        
                        <button class="btn btn-outline-secondary" onclick="sendReminder()">
                            <i class="bi bi-bell me-2"></i>Send Reminder
                        </button>
                    </div>
                </div>
            </div>

            <!-- Offer Timeline -->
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
                                <h6 class="mb-1">Offer Created</h6>
                                <small class="text-muted">{{ $offer->created_at->format('M d, Y g:i A') }}</small>
                            </div>
                        </div>
                        
                        @foreach($offer->activities()->latest()->get() as $activity)
                        <div class="timeline-item">
                            @php
                                $activityColors = [
                                    'created' => 'primary',
                                    'updated' => 'info', 
                                    'email_sent' => 'success',
                                    'withdrawn' => 'danger'
                                ];
                            @endphp
                            <div class="timeline-marker bg-{{ $activityColors[$activity->action] ?? 'secondary' }}"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">{{ $activity->description }}</h6>
                                <small class="text-muted">{{ $activity->created_at->format('M d, Y g:i A') }}</small>
                            </div>
                        </div>
                        @endforeach
                        
                        @if($offer->expiry_date && $offer->expiry_date->isPast() && $offer->status === 'pending')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Offer Expired</h6>
                                <small class="text-muted">{{ $offer->expiry_date->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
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
</style>
@endpush

@push('scripts')
<script>
function withdrawOffer() {
    Swal.fire({
        title: 'Withdraw Offer?',
        text: 'This will withdraw the job offer permanently.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, withdraw!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.offers.withdraw", $offer->id) }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Withdrawn!', response.message, 'success').then(() => {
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

function sendOfferEmail() {
    Swal.fire({
        title: 'Send Offer Email?',
        text: 'This will send the job offer details to the candidate via email.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, send email!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("vendor.offers.send-email", $offer->id) }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                beforeSend: function() {
                    Swal.fire({
                        title: 'Sending...',
                        text: 'Please wait while we send the offer email.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Sent!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to send offer email.', 'error');
                }
            });
        }
    });
}

function sendReminder() {
    Swal.fire('Info', 'Reminder functionality will be implemented soon.', 'info');
}

function downloadOffer() {
    Swal.fire('Info', 'PDF download functionality will be implemented soon.', 'info');
}
</script>
@endpush