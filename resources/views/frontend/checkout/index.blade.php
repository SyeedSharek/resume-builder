@extends('frontend.layout.app')

@section('title', 'Checkout')
@section('description', 'Complete your subscription purchase')

@push('styles')
<style>
.checkout-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.checkout-card {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.plan-summary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
}

.plan-name {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 10px;
}

.plan-price {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 20px;
}

.billing-form .form-group {
    margin-bottom: 25px;
}

.billing-form label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.billing-form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.billing-form .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.payment-methods {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.payment-method {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 20px 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}

.payment-method:hover {
    border-color: #667eea;
    transform: translateY(-2px);
}

.payment-method.selected {
    border-color: #667eea;
    background: #f8f9ff;
}

.payment-method i {
    font-size: 24px;
    color: #667eea;
    margin-bottom: 8px;
}

.payment-method span {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #2c3e50;
}

.order-summary {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 25px;
    margin-top: 30px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #dee2e6;
}

.summary-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    font-weight: 700;
    font-size: 18px;
    color: #2c3e50;
}

.complete-order-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 30px;
}

.complete-order-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.security-info {
    text-align: center;
    margin-top: 20px;
    color: #6c757d;
    font-size: 14px;
}

.security-info i {
    color: #28a745;
    margin-right: 5px;
}
</style>
@endpush

@section('content')
<section class="checkout-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="checkout-card">
                    <h2 class="mb-4">Complete Your Order </h2>

                    <div class="plan-summary">
                        <div class="plan-name">{{ $plan->name }}</div>
                        <div class="plan-price">${{ number_format($plan->price, 2) }}/month</div>
                        <p class="mb-0">{{ $plan->description }}</p>
                    </div>

                    <form action="{{ route('customer.checkout.process') }}" method="POST" class="billing-form">
                        @csrf

                        <h4 class="mb-4">Billing Information</h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="billing_name">Full Name *</label>
                                    <input type="text" class="form-control @error('billing_name') is-invalid @enderror"
                                           id="billing_name" name="billing_name" value="{{ old('billing_name', auth()->user()->name) }}" required>
                                    @error('billing_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="billing_email">Email Address *</label>
                                    <input type="email" class="form-control @error('billing_email') is-invalid @enderror"
                                           id="billing_email" name="billing_email" value="{{ old('billing_email', auth()->user()->email) }}" required>
                                    @error('billing_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="billing_phone">Phone Number *</label>
                                    <input type="tel" class="form-control @error('billing_phone') is-invalid @enderror"
                                           id="billing_phone" name="billing_phone" value="{{ old('billing_phone') }}" required>
                                    @error('billing_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="billing_country">Country *</label>
                                    <select class="form-control @error('billing_country') is-invalid @enderror"
                                            id="billing_country" name="billing_country" required>
                                        <option value="">Select Country</option>
                                        <option value="US" {{ old('billing_country') == 'US' ? 'selected' : '' }}>United States</option>
                                        <option value="BD" {{ old('billing_country') == 'BD' ? 'selected' : '' }}>Bangladesh</option>
                                        <option value="IN" {{ old('billing_country') == 'IN' ? 'selected' : '' }}>India</option>
                                        <option value="PK" {{ old('billing_country') == 'PK' ? 'selected' : '' }}>Pakistan</option>
                                        <option value="UK" {{ old('billing_country') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                        <option value="CA" {{ old('billing_country') == 'CA' ? 'selected' : '' }}>Canada</option>
                                    </select>
                                    @error('billing_country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="billing_address">Address *</label>
                            <textarea class="form-control @error('billing_address') is-invalid @enderror"
                                      id="billing_address" name="billing_address" rows="3" required>{{ old('billing_address') }}</textarea>
                            @error('billing_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="billing_city">City *</label>
                                    <input type="text" class="form-control @error('billing_city') is-invalid @enderror"
                                           id="billing_city" name="billing_city" value="{{ old('billing_city') }}" required>
                                    @error('billing_city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="billing_state">State/Province *</label>
                                    <input type="text" class="form-control @error('billing_state') is-invalid @enderror"
                                           id="billing_state" name="billing_state" value="{{ old('billing_state') }}" required>
                                    @error('billing_state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="billing_zip">ZIP/Postal Code *</label>
                                    <input type="text" class="form-control @error('billing_zip') is-invalid @enderror"
                                           id="billing_zip" name="billing_zip" value="{{ old('billing_zip') }}" required>
                                    @error('billing_zip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <h4 class="mb-3 mt-4">Payment Method</h4>

                        <div class="payment-methods">
                            <div class="payment-method" data-method="cod">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Cash on Delivery</span>
                            </div>
                            <div class="payment-method" data-method="bkash">
                                <i class="fas fa-mobile-alt"></i>
                                <span>bKash</span>
                            </div>
                            <div class="payment-method" data-method="nagad">
                                <i class="fas fa-mobile-alt"></i>
                                <span>Nagad</span>
                            </div>
                            <div class="payment-method" data-method="sslcommerz">
                                <i class="fas fa-credit-card"></i>
                                <span>SSL Commerce</span>
                            </div>
                            <div class="payment-method" data-method="stripe">
                                <i class="fab fa-stripe"></i>
                                <span>Stripe</span>
                            </div>
                            <div class="payment-method" data-method="paypal">
                                <i class="fab fa-paypal"></i>
                                <span>PayPal</span>
                            </div>
                        </div>

                        <input type="hidden" name="payment_method" id="payment_method" required>
                        @error('payment_method')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="complete-order-btn">
                            <i class="fas fa-lock"></i> Complete Order - ${{ number_format($totalAmount, 2) }}
                        </button>
                    </form>

                    <div class="security-info">
                        <i class="fas fa-shield-alt"></i>
                        Your payment information is secure and encrypted
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="checkout-card">
                    <h4 class="mb-4">Order Summary</h4>

                    <div class="order-summary">
                        <div class="summary-row">
                            <span>{{ $plan->name }} Plan</span>
                            <span>${{ number_format($plan->price, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (10%)</span>
                            <span>${{ number_format($taxAmount, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Total</span>
                            <span>${{ number_format($totalAmount, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5>What's Included:</h5>
                        <ul class="list-unstyled mt-3">
                            <li><i class="fas fa-check text-success me-2"></i>
                                @if($plan->max_resumes == -1) Unlimited @else {{ $plan->max_resumes }} @endif Resume(s)
                            </li>
                            @if($plan->ai_resume_builder)
                            <li><i class="fas fa-check text-success me-2"></i> AI Resume Builder</li>
                            @endif
                            <li><i class="fas fa-check text-success me-2"></i>
                                @if($plan->max_premium_templates == -1) Unlimited @else {{ $plan->max_premium_templates }} @endif Premium Template(s)
                            </li>
                            @if($plan->premium_job_access)
                            <li><i class="fas fa-check text-success me-2"></i> Premium Job Access</li>
                            @endif
                            @if($plan->priority_support)
                            <li><i class="fas fa-check text-success me-2"></i> Priority Support</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentMethodInput = document.getElementById('payment_method');

    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            // Remove selected class from all methods
            paymentMethods.forEach(m => m.classList.remove('selected'));

            // Add selected class to clicked method
            this.classList.add('selected');

            // Set the hidden input value
            paymentMethodInput.value = this.dataset.method;
        });
    });
});
</script>
@endsection
