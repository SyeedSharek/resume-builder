@extends('frontend.layout.app')

@section('title', 'Purchase Course')

@push('styles')
<style>
.checkout-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
}

.checkout-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    margin-bottom: 2rem;
}

.course-summary {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: var(--light-bg);
    border-radius: var(--border-radius-sm);
    margin-bottom: 2rem;
}

.course-thumb {
    width: 80px;
    height: 60px;
    border-radius: var(--border-radius-sm);
    background: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.payment-method {
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius-sm);
    padding: 1rem;
    cursor: pointer;
    transition: var(--transition);
    margin-bottom: 1rem;
}

.payment-method:hover {
    border-color: var(--primary-color);
}

.payment-method.selected {
    border-color: var(--primary-color);
    background: rgba(59, 130, 246, 0.05);
}

.payment-method input[type="radio"] {
    display: none;
}

.order-summary {
    background: var(--light-bg);
    padding: 1.5rem;
    border-radius: var(--border-radius-sm);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.summary-row.total {
    font-weight: 600;
    font-size: 1.1rem;
    border-top: 1px solid var(--border-color);
    padding-top: 0.5rem;
    margin-top: 1rem;
}
</style>
@endpush

@section('content')
<section class="checkout-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">Complete Your Purchase</h1>
            <p class="lead mb-0">You're one step away from starting your learning journey</p>
        </div>
    </div>
</section>

<section class="checkout-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="checkout-card">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Course Details</h4>

                        <div class="course-summary">
                            <div class="course-thumb">
                                @if($course->thumbnail)

                                    <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}" class="w-100 h-100 object-fit-cover rounded">
                                @else
                                    <i class="bi bi-play-circle fs-3"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1">{{ $course->title }}</h5>
                                <p class="text-muted mb-1">{{ $course->instructor->name ?? 'Unknown Instructor' }}</p>
                                <small class="text-muted">{{ $course->courseCategory->name ?? 'Uncategorized' }}</small>
                            </div>
                            <div class="text-end">
                                @if($course->discount_price)
                                    <div class="h5 mb-0 text-success">${{ number_format($course->discount_price, 2) }}</div>
                                    <small class="text-muted text-decoration-line-through">${{ number_format($course->price, 2) }}</small>
                                @else
                                    <div class="h5 mb-0">${{ number_format($course->price, 2) }}</div>
                                @endif
                            </div>
                        </div>

                        <h4 class="mb-4">Payment Method</h4>

                        <form id="purchaseForm">
                            @csrf
                            <div class="payment-methods">
                                <label class="payment-method" for="card">
                                    <input type="radio" name="payment_method" value="card" id="card" checked>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-credit-card fs-4 me-3 text-primary"></i>
                                        <div>
                                            <h6 class="mb-0">Credit/Debit Card</h6>
                                            <small class="text-muted">Pay securely with your card</small>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-method" for="paypal">
                                    <input type="radio" name="payment_method" value="paypal" id="paypal">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-paypal fs-4 me-3 text-primary"></i>
                                        <div>
                                            <h6 class="mb-0">PayPal</h6>
                                            <small class="text-muted">Pay with your PayPal account</small>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="mt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="checkout-card">
                    <div class="card-body p-4">
                        <h5 class="mb-4">Order Summary</h5>

                        <div class="order-summary">
                            <div class="summary-row">
                                <span>Course Price:</span>
                                <span>${{ number_format($course->price, 2) }}</span>
                            </div>

                            @if($course->discount_price)
                            <div class="summary-row text-success">
                                <span>Discount:</span>
                                <span>-${{ number_format($course->price - $course->discount_price, 2) }}</span>
                            </div>
                            @endif

                            <div class="summary-row">
                                <span>Tax:</span>
                                <span>$0.00</span>
                            </div>

                            <div class="summary-row total">
                                <span>Total:</span>
                                <span>${{ number_format($course->discount_price ?? $course->price, 2) }}</span>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary w-100 mt-4" id="purchaseBtn">
                            <i class="bi bi-lock me-2"></i>
                            Complete Purchase
                        </button>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i>
                                Secure payment powered by SSL encryption
                            </small>
                        </div>

                        <div class="mt-4">
                            <h6>What you'll get:</h6>
                            <ul class="list-unstyled small">
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Lifetime access to course content
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Certificate of completion
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Access on mobile and desktop
                                </li>
                                <li class="mb-1">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    30-day money-back guarantee
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Simple toast notification function
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
        document.body.appendChild(toastContainer);
    }

    // Create toast element
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' : '#3b82f6';
    toast.style.cssText = `
        background: ${bgColor};
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 300px;
        word-wrap: break-word;
    `;
    toast.textContent = message;

    toastContainer.appendChild(toast);

    // Animate in
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);

    // Remove after 4 seconds
    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 4000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Payment method selection
    const paymentMethods = document.querySelectorAll('.payment-method');
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            paymentMethods.forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
        });
    });

    // Set initial selection
    document.querySelector('.payment-method').classList.add('selected');

    // Purchase button
    const purchaseBtn = document.getElementById('purchaseBtn');
    const purchaseForm = document.getElementById('purchaseForm');

    purchaseBtn.addEventListener('click', function() {
        const termsCheckbox = document.getElementById('terms');

        if (!termsCheckbox.checked) {
            showToast('Please accept the terms and conditions', 'warning');
            return;
        }

        // Show loading state
        purchaseBtn.disabled = true;
        purchaseBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

        // Submit purchase
        const formData = new FormData(purchaseForm);

        fetch('{{ route("customer.purchase.process", $course->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');

                // Redirect to success page
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            } else {
                showToast(data.message, 'error');

                // Reset button
                purchaseBtn.disabled = false;
                purchaseBtn.innerHTML = '<i class="bi bi-lock me-2"></i>Complete Purchase';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Purchase failed. Please try again.', 'error');

            // Reset button
            purchaseBtn.disabled = false;
            purchaseBtn.innerHTML = '<i class="bi bi-lock me-2"></i>Complete Purchase';
        });
    });
});
</script>
@endpush
