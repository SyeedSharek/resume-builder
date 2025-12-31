{{-- 
    Edit Refund Page
    Form to edit refund information with validation and status management
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Edit Refund')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/backend-admin.css') }}">
<style>
.fix {
    margin-left: 250px;
    max-width: calc(100dvw - 250px);
}

/* mobile view code */
@media (max-width: 991.98px) {
    .fix {
        margin-left: 0px;
        max-width: 100dvw;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-0 p-md-5 fix">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="text-center text-md-start">
                <h1 class="page-title-admin">Edit Refund</h1>
                <p class="page-subtitle-admin">Update refund information and status</p>
            </div>
            <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Refunds
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">Refund Information</h5>
                </div>
                <div class="card-body-admin">
                    <form action="{{ route('admin.refunds.update', $refund) }}" method="POST" id="refund-form">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Customer</label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" name="user_id"
                                        required id="user-select">
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id', $refund->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Invoice</label>
                                    <select class="form-select @error('invoice_id') is-invalid @enderror"
                                        name="invoice_id" required id="invoice-select">
                                        <option value="">Select Invoice</option>
                                        @foreach($invoices as $invoice)
                                        <option value="{{ $invoice->id }}" data-user="{{ $invoice->user_id }}"
                                            data-amount="{{ $invoice->total_amount }}"
                                            {{ old('invoice_id', $refund->invoice_id) == $invoice->id ? 'selected' : '' }}>
                                            {{ $invoice->invoice_number }} -
                                            ${{ number_format($invoice->total_amount, 2) }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('invoice_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Refund Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01"
                                            class="form-control @error('amount') is-invalid @enderror" name="amount"
                                            value="{{ old('amount', $refund->amount) }}" required id="amount-input">
                                        @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Maximum refundable amount: <span
                                            id="max-amount">${{ number_format($refund->invoice->total_amount, 2) }}</span></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status">
                                        <option value="pending"
                                            {{ old('status', $refund->status) == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="approved"
                                            {{ old('status', $refund->status) == 'approved' ? 'selected' : '' }}>
                                            Approved</option>
                                        <option value="rejected"
                                            {{ old('status', $refund->status) == 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Refund Reason</label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" name="reason" rows="3"
                                required
                                placeholder="Explain the reason for this refund...">{{ old('reason', $refund->reason) }}</textarea>
                            @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="2"
                                placeholder="Any additional notes or comments...">{{ old('notes', $refund->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Refund</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">Refund Details</h5>
                </div>
                <div class="card-body-admin">
                    <div class="refund-info">
                        <p><strong>Refund ID:</strong> {{ $refund->id }}</p>
                        <p><strong>Created:</strong> {{ $refund->created_at->format('M d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $refund->updated_at->format('M d, Y') }}</p>
                        <p><strong>Current Status:</strong>
                            <span class="badge bg-{{ $refund->status_badge }}">{{ ucfirst($refund->status) }}</span>
                        </p>
                        <p><strong>Customer:</strong> {{ $refund->user->name }}</p>
                        <p><strong>Invoice:</strong> {{ $refund->invoice->invoice_number }}</p>
                    </div>

                    @if($refund->status === 'pending')
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-clock"></i>
                        <strong>Pending Review</strong><br>
                        This refund is awaiting approval or rejection.
                    </div>
                    @elseif($refund->status === 'approved')
                    <div class="alert alert-success mt-3">
                        <i class="bi bi-check-circle"></i>
                        <strong>Refund Approved</strong><br>
                        This refund has been approved for processing.
                    </div>
                    @elseif($refund->status === 'rejected')
                    <div class="alert alert-danger mt-3">
                        <i class="bi bi-x-circle"></i>
                        <strong>Refund Rejected</strong><br>
                        This refund request has been rejected.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user-select');
    const invoiceSelect = document.getElementById('invoice-select');
    const amountInput = document.getElementById('amount-input');
    const maxAmountSpan = document.getElementById('max-amount');

    // Filter invoices based on selected user
    userSelect.addEventListener('change', function() {
        const selectedUserId = this.value;
        const invoiceOptions = invoiceSelect.querySelectorAll('option');

        invoiceOptions.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
            } else {
                const optionUserId = option.getAttribute('data-user');
                option.style.display = optionUserId === selectedUserId ? 'block' : 'none';
            }
        });
    });

    // Update max amount when invoice is selected
    invoiceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const maxAmount = parseFloat(selectedOption.getAttribute('data-amount'));
            maxAmountSpan.textContent = '$' + maxAmount.toFixed(2);
            amountInput.setAttribute('max', maxAmount);
        } else {
            maxAmountSpan.textContent = '$0.00';
            amountInput.removeAttribute('max');
        }
    });

    // Validate amount doesn't exceed invoice total
    amountInput.addEventListener('input', function() {
        const maxAmount = parseFloat(this.getAttribute('max'));
        const currentAmount = parseFloat(this.value);

        if (maxAmount && currentAmount > maxAmount) {
            this.setCustomValidity('Refund amount cannot exceed invoice total');
        } else {
            this.setCustomValidity('');
        }
    });

    // Initialize max amount on page load
    const selectedInvoice = invoiceSelect.options[invoiceSelect.selectedIndex];
    if (selectedInvoice.value) {
        const maxAmount = parseFloat(selectedInvoice.getAttribute('data-amount'));
        amountInput.setAttribute('max', maxAmount);
    }
});
</script>
@endpush
@endsection