@extends('backend.admin.layouts.app')

@section('title', 'Edit Payout')

@push('styles')
<style>
.edit-header {
    background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);
    color: white;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
}
.form-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
}
.form-floating {
    margin-bottom: 1.5rem;
}
.form-floating > .form-control,
.form-floating > .form-select {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}
.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #fd7e14;
    box-shadow: 0 0 0 0.2rem rgba(253, 126, 20, 0.25);
}
.form-floating > label {
    color: #6c757d;
    font-weight: 500;
}
.action-btn {
    border-radius: 25px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
}
.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.form-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
}
.section-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}
.section-title i {
    margin-right: 0.5rem;
    color: #fd7e14;
}
.status-indicator {
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Modern Header -->
    <div class="edit-header">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
            <div class="mb-3 mb-sm-0">
                <h2 class="mb-2">Edit Payout #{{ $payout->id }}</h2>
                <p class="mb-0 opacity-75">Update payout details and manage status</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.payouts.show', $payout) }}" class="btn btn-light action-btn">
                    <i class="bi bi-eye me-2"></i>View Details
                </a>
                <a href="{{ route('admin.payouts.index') }}" class="btn btn-outline-light action-btn">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.payouts.update', $payout) }}" method="POST" id="payoutForm">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Main Form -->
            <div class="col-lg-8">
                <div class="card form-card">
                    <div class="card-body p-4">
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-person-circle"></i>Instructor & Amount
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                            <option value="">Choose instructor...</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ old('user_id', $payout->user_id) == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="user_id">Instructor <span class="text-danger">*</span></label>
                                        @error('user_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $payout->amount) }}" step="0.01" min="0" required placeholder="0.00">
                                        <label for="amount">Payout Amount <span class="text-danger">*</span></label>
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-credit-card"></i>Payment Information
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                            <option value="">Choose method...</option>
                                            <option value="paypal" {{ old('payment_method', $payout->payment_method) == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                            <option value="bank_transfer" {{ old('payment_method', $payout->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                            <option value="stripe" {{ old('payment_method', $payout->payment_method) == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                            <option value="other" {{ old('payment_method', $payout->payment_method) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                        @error('payment_method')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                        </select>
                                        <label for="status">Status <span class="text-danger">*</span></label>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-chat-text"></i>Additional Details
                            </h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="payment_details" id="payment_details" class="form-control @error('payment_details') is-invalid @enderror" style="height: 100px" placeholder="Payment account details, transaction ID, etc.">{{ old('payment_details', $payout->payment_details) }}</textarea>
                                        <label for="payment_details">Payment Details</label>
                                        @error('payment_details')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" style="height: 100px" placeholder="Additional notes or comments">{{ old('notes', $payout->notes) }}</textarea>
                                        <label for="notes">Notes</label>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary & Actions -->
            <div class="col-lg-4">
                <!-- Current Status -->
                <div class="card form-card mb-4">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0">Current Status</h5>
                    </div>
                    <div class="card-body text-center">
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'approved' => 'info',
                                'paid' => 'success',
                                'rejected' => 'danger'
                            ];
                            $currentColor = $statusColors[$payout->status] ?? 'secondary';
                        @endphp
                        <div class="status-indicator bg-{{ $currentColor }} text-white mb-3">
                            {{ ucfirst($payout->status) }}
                        </div>
                        <p class="text-muted mb-0">Created: {{ $payout->created_at->format('M d, Y') }}</p>
                        @if($payout->processed_at)
                        <p class="text-muted mb-0">Processed: {{ $payout->processed_at->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Updated Summary -->
                <div class="card form-card">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0">Updated Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Instructor:</span>
                            <span id="selected-instructor">{{ $payout->user ? $payout->user->name : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Amount:</span>
                            <span id="payout-amount" class="fw-bold text-success">${{ number_format($payout->amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Method:</span>
                            <span id="payment-method-display">{{ ucfirst($payout->payment_method) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Status:</span>
                            <span id="status-display" class="badge bg-{{ $currentColor }}">{{ ucfirst($payout->status) }}</span>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning action-btn">
                                <i class="bi bi-check-circle me-2"></i>Update Payout
                            </button>
                            <a href="{{ route('admin.payouts.show', $payout) }}" class="btn btn-outline-info action-btn">
                                <i class="bi bi-eye me-2"></i>View Details
                            </a>
                            <a href="{{ route('admin.payouts.index') }}" class="btn btn-outline-secondary action-btn">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Update summary on form changes
    $('#user_id').on('change', function() {
        const selectedText = $(this).find('option:selected').text();
        $('#selected-instructor').text(selectedText === 'Choose instructor...' ? 'Not selected' : selectedText.split(' (')[0]);
    });

    $('#amount').on('input', function() {
        const amount = parseFloat($(this).val()) || 0;
        $('#payout-amount').text('$' + amount.toFixed(2));
    });

    $('#payment_method').on('change', function() {
        const method = $(this).val();
        $('#payment-method-display').text(method ? method.replace('_', ' ').toUpperCase() : 'Not selected');
    });

    $('#status').on('change', function() {
        const status = $(this).val();
        const badges = {
            'pending': 'warning',
            'approved': 'info',
            'paid': 'success',
            'rejected': 'danger'
        };
        $('#status-display').removeClass().addClass('badge bg-' + (badges[status] || 'secondary')).text(status.charAt(0).toUpperCase() + status.slice(1));
    });

    // Form validation
    $('#payoutForm').on('submit', function(e) {
        const requiredFields = ['user_id', 'amount', 'payment_method', 'status'];
        let isValid = true;

        requiredFields.forEach(function(field) {
            const value = $('#' + field).val();
            if (!value || value.trim() === '') {
                isValid = false;
                $('#' + field).addClass('is-invalid');
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Please fill in all required fields.', 'error');
            } else {
                alert('Please fill in all required fields.');
            }
        }
    });
});
</script>
@endpush
@endsection
