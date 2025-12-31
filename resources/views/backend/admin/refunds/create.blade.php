{{-- 
    Create Refund Page
    Form to create new refund with validation and user/invoice selection
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Create Refund')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/backend-admin.css') }}">
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-admin">Create New Refund</h1>
                <p class="page-subtitle-admin">Process a refund request for a customer</p>
            </div>
            <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Refunds
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">Refund Information</h5>
                </div>
                <div class="card-body-admin">
                    <form action="{{ route('admin.refunds.store') }}" method="POST" id="refund-form">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Customer <span class="text-danger">*</span></label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" required id="user-select">
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
                                    <label class="form-label">Invoice <span class="text-danger">*</span></label>
                                    <select class="form-select @error('invoice_id') is-invalid @enderror" name="invoice_id" required id="invoice-select">
                                        <option value="">Select Invoice</option>
                                        @foreach($invoices as $invoice)
                                            <option value="{{ $invoice->id }}" 
                                                    data-user="{{ $invoice->user_id }}" 
                                                    data-amount="{{ $invoice->total_amount }}"
                                                    {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}>
                                                {{ $invoice->invoice_number }} - ${{ number_format($invoice->total_amount, 2) }}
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Refund Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                               name="amount" value="{{ old('amount') }}" required id="amount-input">
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Maximum refundable amount: <span id="max-amount">$0.00</span></small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Refund Reason <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      name="reason" rows="3" required placeholder="Explain the reason for this refund...">{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      name="notes" rows="2" placeholder="Any additional notes or comments...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Refund</button>
                        </div>
                    </form>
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
            
            invoiceSelect.value = '';
            amountInput.value = '';
            maxAmountSpan.textContent = '$0.00';
            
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
                amountInput.value = maxAmount.toFixed(2);
            } else {
                maxAmountSpan.textContent = '$0.00';
                amountInput.removeAttribute('max');
                amountInput.value = '';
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
    });
</script>
@endpush
@endsection