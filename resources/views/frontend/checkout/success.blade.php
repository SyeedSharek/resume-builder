@extends('frontend.layout.app')

@section('title', 'Order Successful')
@section('description', 'Your order has been placed successfully')

@push('styles')
<style>
.success-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.success-card {
    background: white;
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    color: #333;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.success-icon {
    font-size: 80px;
    color: #28a745;
    margin-bottom: 30px;
}

.success-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #2c3e50;
}

.success-message {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 40px;
    line-height: 1.6;
}

.order-details {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 30px;
    margin: 40px 0;
    text-align: left;
}

.order-details h4 {
    color: #2c3e50;
    margin-bottom: 20px;
    font-weight: 600;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #dee2e6;
}

.detail-row:last-child {
    border-bottom: none;
    font-weight: 600;
    color: #2c3e50;
}

.action-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    color: white;
}

.btn-outline {
    background: transparent;
    border: 2px solid #667eea;
    color: #667eea;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.status-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-completed {
    background: #d4edda;
    color: #155724;
}

.status-processing {
    background: #cce7ff;
    color: #004085;
}

.next-steps {
    background: #e8f4fd;
    border-left: 4px solid #667eea;
    padding: 20px;
    margin-top: 30px;
    border-radius: 0 10px 10px 0;
}

.next-steps h5 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.next-steps ul {
    margin: 0;
    padding-left: 20px;
}

.next-steps li {
    margin-bottom: 8px;
    color: #495057;
}
</style>
@endpush

@section('content')
<section class="success-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="success-card">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <h1 class="success-title">Order Placed Successfully!</h1>

                    <p class="success-message">
                        Thank you for your purchase! Your order has been received and is being processed.
                        You will receive a confirmation email shortly with your order details.
                    </p>

                    <div class="order-details">
                        <h4><i class="fas fa-receipt me-2"></i>Order Details</h4>

                        <div class="detail-row">
                            <span>Order Number:</span>
                            <span><strong>{{ $order->order_number }}</strong></span>
                        </div>

                        <div class="detail-row">
                            <span>Plan:</span>
                             <span>{{ $order->plan ? $order->plan->name : 'N/A' }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Amount:</span>
                            <span>${{ number_format($order->total - $order->tax_amount, 2) }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Tax:</span>
                            <span>${{ number_format($order->tax_amount, 2) }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Total:</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Payment Method:</span>
                            <span class="text-capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Status:</span>
                            <span>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </span>
                        </div>

                        <div class="detail-row">
                            <span>Order Date:</span>
                            <span>{{ $order->created_at->format('M d, Y \a\t h:i A') }}</span>
                        </div>
                    </div>

                    @if($order->status === 'completed')
                    <div class="next-steps">
                        <h5><i class="fas fa-rocket me-2"></i>What's Next?</h5>
                        <ul>
                            <li>Your subscription is now active and ready to use</li>
                            <li>Access all premium features from your dashboard</li>
                            <li>Start building professional resumes with AI assistance</li>
                            <li>Apply to premium job listings</li>
                            <li>Enroll in premium courses</li>
                        </ul>
                    </div>
                    @elseif($order->payment_method === 'cod')
                    <div class="next-steps">
                        <h5><i class="fas fa-info-circle me-2"></i>Payment Information</h5>
                        <ul>
                            <li>Your order is confirmed with Cash on Delivery</li>
                            <li>Our team will contact you within 24 hours</li>
                            <li>Payment will be collected upon service activation</li>
                            <li>Your subscription will be activated after payment confirmation</li>
                        </ul>
                    </div>
                    @else
                    <div class="next-steps">
                        <h5><i class="fas fa-clock me-2"></i>Processing Your Payment</h5>
                        <ul>
                            <li>Your payment is being processed</li>
                            <li>You will receive an email confirmation once completed</li>
                            <li>Your subscription will be activated automatically</li>
                            <li>This usually takes 5-10 minutes</li>
                        </ul>
                    </div>
                    @endif

                    <div class="action-buttons">
                        @if($order->status === 'completed')
                            <a href="{{ route('customer.dashboard') }}" class="btn-primary">
                                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                            </a>
                        @endif

                        <a href="{{ route('customer.subscriptions.index') }}" class="btn-outline">
                            <i class="fas fa-list me-2"></i>View Subscriptions
                        </a>

                        <a href="{{ route('customer.payments.history') }}" class="btn-outline">
                            <i class="fas fa-history me-2"></i>Payment History
                        </a>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <p class="mb-0 text-muted">
                            <i class="fas fa-envelope me-2"></i>
                            Need help? Contact our support team at
                            <a href="mailto:support@resumebuilder.com">support@resumebuilder.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
