{{-- 
    Refund Details View Page
    Professional refund display with customer information and processing details
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Refund Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/backend-admin.css') }}">
<style>
.refund-header {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    padding: 2rem;
    border-radius: 12px 12px 0 0;
}

.refund-body {
    padding: 2rem;
}

.refund-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    border-left: 4px solid #e74c3c;
}

.status-badge-large {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}

.main-content {
    margin-left: 110px;
    max-width: calc(100dvw - 150px);
}

@media (max-width: 991.98px) {
    .refund-header {
        padding: 1.25rem;
        text-align: center;
    }

    .refund-header h2 {
        font-size: 1.25rem;
    }

    .refund-header p {
        font-size: 0.875rem;
    }

    .refund-body {
        padding: 1.25rem;
    }

    .refund-summary {
        margin-top: 1.5rem;
    }
}

@media (max-width: 575.98px) {
    .main-content {
        margin-left: 0px;
    }

    .page-header-admin {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 1rem;
    }

    .page-header-admin .btn {
        width: 100%;
    }

    .refund-header {
        border-radius: 8px 8px 0 0;
    }

    .refund-body {
        padding: 1rem;
    }

    .refund-summary {
        padding: 1rem;
    }

    table.table td {
        font-size: 0.875rem;
        word-break: break-word;
    }

    .status-badge-large {
        display: inline-block;
        margin-top: 0.5rem;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-0 p-md-5 main-content">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div
            class="d-flex flex-column flex-md-row justify-content-center justify-content-md-between align-items-center">
            <div class="text-center text-md-start">
                <h1 class="page-title-admin">Refund Details</h1>
                <p class="page-subtitle-admin">Refund ID: {{ $refund->id }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.refunds.edit', $refund) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Refund
                </a>
                <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Refunds
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-admin">
                {{-- Refund Header --}}
                <div class="refund-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2 class="mb-1">Refund Request #{{ $refund->id }}</h2>
                            <p class="mb-0 opacity-75">Created: {{ $refund->created_at->format('F d, Y') }}</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="badge status-badge-large bg-{{ $refund->status_badge }}">
                                {{ ucfirst($refund->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Refund Body --}}
                <div class="refund-body">
                    <div class="row mb-4">
                        {{-- Customer Information --}}
                        <div class="col-md-6">
                            <h5 class="mb-3">Customer Information:</h5>
                            <div class="customer-info">
                                <h6 class="mb-1">{{ $refund->user->name }}</h6>
                                <p class="text-muted mb-1">{{ $refund->user->email }}</p>
                                @if($refund->user->phone)
                                <p class="text-muted mb-1">{{ $refund->user->phone }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Invoice Information --}}
                        <div class="col-md-6">
                            <h5 class="mb-3">Related Invoice:</h5>
                            <div class="invoice-meta">
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Invoice Number:</strong></div>
                                    <div class="col-6">{{ $refund->invoice->invoice_number }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Invoice Amount:</strong></div>
                                    <div class="col-6">${{ number_format($refund->invoice->total_amount, 2) }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Invoice Date:</strong></div>
                                    <div class="col-6">{{ $refund->invoice->created_at->format('M d, Y') }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Invoice Status:</strong></div>
                                    <div class="col-6">
                                        <span class="badge bg-{{ $refund->invoice->status_badge }}">
                                            {{ ucfirst($refund->invoice->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Refund Details --}}
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="mb-3">Refund Details:</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td><strong>Refund Amount</strong></td>
                                            <td class="text-end">${{ number_format($refund->amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Refund Reason</strong></td>
                                            <td>{{ $refund->reason }}</td>
                                        </tr>
                                        @if($refund->notes)
                                        <tr>
                                            <td><strong>Additional Notes</strong></td>
                                            <td>{{ $refund->notes }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Request Date</strong></td>
                                            <td>{{ $refund->created_at->format('M d, Y \a\t H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Updated</strong></td>
                                            <td>{{ $refund->updated_at->format('M d, Y \a\t H:i') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            {{-- Status Actions --}}
                            @if($refund->status === 'pending')
                            <div class="alert alert-warning">
                                <i class="bi bi-clock"></i>
                                <strong>Pending Review</strong><br>
                                This refund request is awaiting approval or rejection.
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-success action-btn"
                                    data-url="{{ route('admin.refunds.approve', $refund) }}" data-action="approve">
                                    <i class="bi bi-check-circle"></i> Approve Refund
                                </button>
                                <button class="btn btn-danger action-btn"
                                    data-url="{{ route('admin.refunds.reject', $refund) }}" data-action="reject">
                                    <i class="bi bi-x-circle"></i> Reject Refund
                                </button>
                            </div>
                            @elseif($refund->status === 'approved')
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i>
                                <strong>Refund Approved</strong><br>
                                This refund has been approved and should be processed for payment.
                            </div>
                            @elseif($refund->status === 'rejected')
                            <div class="alert alert-danger">
                                <i class="bi bi-x-circle"></i>
                                <strong>Refund Rejected</strong><br>
                                This refund request has been rejected and will not be processed.
                            </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <div class="refund-summary">
                                <h5 class="mb-3">Summary</h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Original Invoice:</span>
                                    <span>${{ number_format($refund->invoice->total_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Refund Amount:</span>
                                    <span class="text-danger">-${{ number_format($refund->amount, 2) }}</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Net Amount:</strong>
                                    <strong>${{ number_format($refund->invoice->total_amount - $refund->amount, 2) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    $(document).on('click', '.action-btn', function(e) {
        e.preventDefault();
        const url = $(this).data('url');
        const action = $(this).data('action');
        const actionText = action === 'approve' ? 'approve' : 'reject';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Confirm Action',
                text: `Are you sure you want to ${actionText} this refund?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: action === 'approve' ? '#28a745' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Yes, ${actionText} it`
            }).then((result) => {
                if (result.isConfirmed) {
                    executeAction();
                }
            });
        } else {
            if (confirm(`Are you sure you want to ${actionText} this refund?`)) {
                executeAction();
            }
        }

        function executeAction() {
            $.post(url, {
                _token: '{{ csrf_token() }}'
            }).done(function(response) {
                if (response.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    }
                    location.reload();
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message);
                    }
                }
            }).fail(function() {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Action failed. Please try again.');
                }
            });
        }
    });
});
</script>
@endpush
@endsection