@extends('backend.admin.layouts.app')

@section('title', 'Payout Details')

@push('styles')
<style>
.payout-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
}
.info-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}
.info-card:hover {
    transform: translateY(-5px);
}
.status-badge {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    border-radius: 25px;
}
.action-btn {
    border-radius: 25px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}
.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.detail-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}
.detail-label {
    font-weight: 600;
    color: #6c757d;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.detail-value {
    font-size: 1.1rem;
    color: #2c3e50;
    margin-top: 0.25rem;
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Modern Header -->
    <div class="payout-header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
            <div class="mb-3 mb-sm-0">
                <h2 class="mb-2">Payout Request #{{ $payout->id }}</h2>
                <p class="mb-0 opacity-75">Manage instructor payout details and status</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.payouts.edit', $payout) }}" class="btn btn-light action-btn">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <a href="{{ route('admin.payouts.index') }}" class="btn btn-outline-light action-btn">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Info Card -->
        <div class="col-lg-8">
            <div class="card info-card">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="detail-section">
                                <div class="detail-label">Instructor Information</div>
                                <div class="d-flex align-items-center mt-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="bi bi-person text-white"></i>
                                    </div>
                                    <div>
                                        <div class="detail-value">{{ $payout->user ? $payout->user->name : 'N/A' }}</div>
                                        <small class="text-muted">{{ $payout->user ? $payout->user->email : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-section">
                                <div class="detail-label">Payout Amount</div>
                                <div class="detail-value text-success fs-2 fw-bold mt-2">
                                    {{ $payout->formatted_amount }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-section">
                                <div class="detail-label">Payment Method</div>
                                <div class="detail-value">
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        <i class="bi bi-credit-card me-2"></i>{{ ucfirst($payout->payment_method) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-section">
                                <div class="detail-label">Status</div>
                                <div class="detail-value">
                                    @php
                                        $badges = [
                                            'pending' => ['warning', 'clock'],
                                            'approved' => ['info', 'check-circle'],
                                            'paid' => ['success', 'cash-stack'],
                                            'rejected' => ['danger', 'x-circle']
                                        ];
                                        $badge = $badges[$payout->status] ?? ['secondary', 'question'];
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }} status-badge">
                                        <i class="bi bi-{{ $badge[1] }} me-2"></i>{{ ucfirst($payout->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Card -->
        <div class="col-lg-4">
            <div class="card info-card">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="mb-0">Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Request Created</h6>
                                <small class="text-muted">{{ $payout->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @if($payout->requested_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Payout Requested</h6>
                                <small class="text-muted">{{ $payout->requested_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        @if($payout->processed_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Processed</h6>
                                <small class="text-muted">{{ $payout->processed_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Details -->
    @if($payout->payment_details || $payout->notes || $payout->admin_notes)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card info-card">
                <div class="card-body p-4">
                    @if($payout->payment_details)
                    <div class="detail-section">
                        <div class="detail-label">Payment Details</div>
                        <div class="detail-value">{{ $payout->payment_details }}</div>
                    </div>
                    @endif
                    @if($payout->notes)
                    <div class="detail-section">
                        <div class="detail-label">Notes</div>
                        <div class="detail-value">{{ $payout->notes }}</div>
                    </div>
                    @endif
                    @if($payout->admin_notes)
                    <div class="detail-section">
                        <div class="detail-label">Admin Notes</div>
                        <div class="detail-value">{{ $payout->admin_notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    @if($payout->status === 'pending' || $payout->status === 'approved')
    <div class="row mt-4">
        <div class="col-12">
            <div class="card info-card">
                <div class="card-body p-4 text-center">
                    <h5 class="mb-3">Quick Actions</h5>
                    <div class="d-flex justify-content-center gap-3">
                        @if($payout->status === 'pending')
                        <button type="button" class="btn btn-success action-btn" onclick="updateStatus('approved')">
                            <i class="bi bi-check-circle me-2"></i>Approve Payout
                        </button>
                        <button type="button" class="btn btn-danger action-btn" onclick="updateStatus('rejected')">
                            <i class="bi bi-x-circle me-2"></i>Reject Payout
                        </button>
                        @endif
                        @if($payout->status === 'approved')
                        <button type="button" class="btn btn-success action-btn" onclick="updateStatus('paid')">
                            <i class="bi bi-cash me-2"></i>Mark as Paid
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function updateStatus(status) {
    const messages = {
        'approved': 'Are you sure you want to approve this payout?',
        'rejected': 'Are you sure you want to reject this payout?',
        'paid': 'Are you sure you want to mark this payout as paid?'
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Confirm Action',
            text: messages[status],
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, proceed'
        }).then((result) => {
            if (result.isConfirmed) {
                executeStatusUpdate(status);
            }
        });
    } else {
        if (confirm(messages[status])) {
            executeStatusUpdate(status);
        }
    }
}

function executeStatusUpdate(status) {
    const routes = {
        'approved': '{{ route("admin.payouts.approve", $payout) }}',
        'rejected': '{{ route("admin.payouts.reject", $payout) }}',
        'paid': '{{ route("admin.payouts.mark-paid", $payout) }}'
    };

    $.ajax({
        url: routes[status],
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    location.reload();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', response.message, 'error');
                } else {
                    alert(response.message || 'An error occurred.');
                }
            }
        },
        error: function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'An error occurred while updating the payout status.', 'error');
            } else {
                alert('An error occurred while updating the payout status.');
            }
        }
    });
}
</script>
<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}
.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}
.timeline-marker {
    position: absolute;
    left: -1.75rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.timeline-content {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
</style>
@endpush
@endsection