@extends('frontend.layout.app')

@section('title', 'Payment History')
@section('description', 'View your payment history and invoices')

@push('styles')
<style>
.payment-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.payment-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.payment-item {
    display: flex;
    justify-content: between;
    align-items: center;
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.payment-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.payment-info {
    flex: 1;
}

.payment-info h6 {
    margin: 0 0 8px 0;
    font-weight: 600;
    color: #2c3e50;
}

.payment-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 5px;
}

.payment-meta span {
    font-size: 14px;
    color: #6c757d;
}

.payment-amount {
    font-size: 20px;
    font-weight: 700;
    color: #2c3e50;
    margin-right: 20px;
}

.payment-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #667eea;
    color: white;
    border: 1px solid #667eea;
}

.btn-primary:hover {
    background: #5a6fd8;
    color: white;
}

.btn-outline-secondary {
    background: transparent;
    color: #6c757d;
    border: 1px solid #6c757d;
}

.btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-completed {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cce7ff;
    color: #004085;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.status-refunded {
    background: #e2e3e5;
    color: #383d41;
}

.payment-method-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 16px;
    color: white;
}

.method-cod { background: #28a745; }
.method-bkash { background: #e91e63; }
.method-nagad { background: #ff9800; }
.method-sslcommerz { background: #2196f3; }
.method-stripe { background: #6772e5; }
.method-paypal { background: #0070ba; }
.method-payoneer { background: #ff4800; }

.empty-state {
    text-align: center;
    padding: 60px 30px;
}

.empty-icon {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 30px;
}

.filter-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.filter-row {
    display: flex;
    gap: 15px;
    align-items: end;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
    display: block;
}

.filter-group select,
.filter-group input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    font-size: 14px;
}

.btn-filter {
    background: #667eea;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    height: fit-content;
}

.summary-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<section class="payment-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Payment History</h1>
            </div>
        </div>

        @if($payments->count() > 0)
        <!-- Summary Stats -->
        <div class="summary-stats">
            <div class="stat-card">
                <div class="stat-value">${{ number_format($payments->where('status', 'completed')->sum('total'), 2) }}</div>
                <div class="stat-label">Total Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $payments->where('status', 'completed')->count() }}</div>
                <div class="stat-label">Successful Payments</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $payments->where('status', 'pending')->count() }}</div>
                <div class="stat-label">Pending Payments</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $payments->count() }}</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="{{ route('customer.payments.history') }}">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All Status</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Payment Method</label>
                        <select name="payment_method">
                            <option value="">All Methods</option>
                            <option value="cod" {{ request('payment_method') == 'cod' ? 'selected' : '' }}>Cash on Delivery</option>
                            <option value="bkash" {{ request('payment_method') == 'bkash' ? 'selected' : '' }}>bKash</option>
                            <option value="nagad" {{ request('payment_method') == 'nagad' ? 'selected' : '' }}>Nagad</option>
                            <option value="stripe" {{ request('payment_method') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                            <option value="paypal" {{ request('payment_method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                    </div>
                    <div class="filter-group">
                        <label>To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}">
                    </div>
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Payment List -->
        <div class="payment-card">
            @foreach($payments as $payment)
            <div class="payment-item">
                <div class="payment-method-icon method-{{ $payment->payment_method }}">
                    @switch($payment->payment_method)
                        @case('cod')
                            <i class="fas fa-money-bill-wave"></i>
                            @break
                        @case('bkash')
                        @case('nagad')
                            <i class="fas fa-mobile-alt"></i>
                            @break
                        @case('stripe')
                            <i class="fab fa-stripe"></i>
                            @break
                        @case('paypal')
                            <i class="fab fa-paypal"></i>
                            @break
                        @default
                            <i class="fas fa-credit-card"></i>
                    @endswitch
                </div>

                <div class="payment-info">
                    <h6>{{ $payment->plan->name ?? 'N/A' }} - {{ $payment->order_number }}</h6>
                    <div class="payment-meta">
                        <span><i class="fas fa-calendar me-1"></i>{{ $payment->created_at->format('M d, Y \a\t h:i A') }}</span>
                        <span><i class="fas fa-credit-card me-1"></i>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                        @if($payment->paid_at)
                        <span><i class="fas fa-check me-1"></i>Paid on {{ $payment->paid_at->format('M d, Y') }}</span>
                        @endif
                    </div>
                </div>

                <div class="payment-amount">
                    ${{ number_format($payment->total, 2) }}
                </div>

                <div class="payment-actions">
                    <span class="status-badge status-{{ $payment->status }}">
                        {{ ucfirst($payment->status) }}
                    </span>

                    @if($payment->status === 'completed')
                    <a href="{{ route('customer.subscriptions.invoices.download', $payment) }}"
                       class="btn-sm btn-primary">
                        <i class="fas fa-download me-1"></i>Invoice
                    </a>
                    @endif

                    <a href="#" class="btn-sm btn-outline-secondary"
                       onclick="showPaymentDetails({{ $payment->id }})">
                        <i class="fas fa-eye me-1"></i>Details
                    </a>
                </div>
            </div>
            @endforeach

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $payments->links() }}
            </div>
        </div>
        @else
        <div class="payment-card empty-state">
            <div class="empty-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <h3>No Payment History</h3>
            <p class="text-muted mb-4">You haven't made any payments yet. Start by choosing a subscription plan.</p>
            <a href="{{ route('pricing.index') }}" class="btn btn-primary">
                <i class="fas fa-rocket me-2"></i>Choose a Plan
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Payment Details Modal -->
<div class="modal fade" id="paymentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="paymentDetailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function showPaymentDetails(paymentId) {
    // This would typically make an AJAX call to get payment details
    // For now, we'll just show a placeholder
    document.getElementById('paymentDetailsContent').innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading payment details...</p>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('paymentDetailsModal'));
    modal.show();

    // Simulate loading
    setTimeout(() => {
        document.getElementById('paymentDetailsContent').innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Order Information</h6>
                    <p><strong>Order ID:</strong> #${paymentId}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Completed</span></p>
                    <p><strong>Date:</strong> ${new Date().toLocaleDateString()}</p>
                </div>
                <div class="col-md-6">
                    <h6>Billing Information</h6>
                    <p><strong>Amount:</strong> $29.00</p>
                    <p><strong>Tax:</strong> $2.90</p>
                    <p><strong>Total:</strong> $31.90</p>
                </div>
            </div>
        `;
    }, 1000);
}
</script>
@endsection
