@extends('backend.instructor.layouts.app')

@section('title', 'Request Payout')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-plus-circle text-primary me-2"></i>Request Payout
                    </h1>
                    <p class="text-muted mb-0">Request a payout from your available earnings</p>
                </div>
                <a href="{{ route('instructor.payouts.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Payouts
                </a>
            </div>
        </div>
    </div>

    <!-- Payout Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-credit-card me-1"></i>Payout Request
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('instructor.payouts.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Payout Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" step="0.01" min="50" max="{{ $availableBalance }}" 
                                           value="{{ old('amount') }}" required>
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Available balance: ${{ number_format($availableBalance, 2) }}
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="paypal" {{ old('payment_method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="stripe" {{ old('payment_method') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_details" class="form-label">Payment Details <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('payment_details') is-invalid @enderror" 
                                      id="payment_details" name="payment_details" rows="3" 
                                      placeholder="Enter your payment details (email for PayPal, account details for bank transfer, etc.)" 
                                      required>{{ old('payment_details') }}</textarea>
                            @error('payment_details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Available Balance -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="bi bi-wallet2 me-1"></i>Available Balance
                    </h6>
                </div>
                <div class="card-body text-center">
                    <h2 class="text-success mb-3">${{ number_format($availableBalance, 2) }}</h2>
                    <p class="text-muted mb-0">Ready for payout</p>
                </div>
            </div>

            <!-- Payout Guidelines -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-info-circle me-1"></i>Payout Guidelines
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="bi bi-lightbulb me-1"></i>Important Notes</h6>
                        <ul class="mb-0 small">
                            <li>Minimum payout: $50.00</li>
                            <li>Processing time: 3-5 business days</li>
                            <li>Ensure payment details are accurate</li>
                            <li>You'll receive email confirmation</li>
                            <li>Contact support for any issues</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Quick amount buttons
    const availableBalance = {{ $availableBalance }};
    
    // Add quick amount buttons
    const amountInput = $('#amount');
    const quickAmounts = [50, 100, 250, 500];
    
    let buttonsHtml = '<div class="mt-2">';
    quickAmounts.forEach(amount => {
        if (amount <= availableBalance) {
            buttonsHtml += `<button type="button" class="btn btn-sm btn-outline-primary me-1 mb-1" onclick="setAmount(${amount})">$${amount}</button>`;
        }
    });
    if (availableBalance > 500) {
        buttonsHtml += `<button type="button" class="btn btn-sm btn-outline-success" onclick="setAmount(${availableBalance})">Max ($${availableBalance.toFixed(2)})</button>`;
    }
    buttonsHtml += '</div>';
    
    amountInput.parent().after(buttonsHtml);
});

function setAmount(amount) {
    $('#amount').val(amount);
}
</script>
@endpush