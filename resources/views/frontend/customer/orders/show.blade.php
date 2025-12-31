@extends('frontend.layout.app')

@section('title', 'Order Details')

@push('styles')
<style>
:root {
    --primary-color: #3b82f6;
    --primary-dark: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
    --border-radius: 8px;
}

.order-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
}

.order-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.order-container {
    padding: 2rem 0;
}

.order-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    margin-bottom: 2rem;
}

.order-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.order-info h2 {
    margin: 0;
    color: var(--text-primary);
    font-size: 1.5rem;
}

.order-meta {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

.order-status {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-completed {
    background: var(--success-color);
    color: white;
}

.status-pending {
    background: var(--warning-color);
    color: white;
}

.status-cancelled {
    background: var(--danger-color);
    color: white;
}

.status-processing {
    background: var(--primary-color);
    color: white;
}

.order-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.action-btn {
    padding: 0.5rem 1rem;
    border: 1px solid var(--border-color);
    background: white;
    color: var(--text-secondary);
    border-radius: var(--border-radius);
    font-size: 0.875rem;
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.action-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    text-decoration: none;
}

.action-btn.btn-primary {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.action-btn.btn-danger:hover {
    background: var(--danger-color);
    border-color: var(--danger-color);
}

.order-body {
    padding: 1.5rem;
}

.order-items {
    margin-bottom: 2rem;
}

.order-items h3 {
    color: var(--text-primary);
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.item-list {
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    overflow: hidden;
}

.item-row {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    transition: var(--transition);
}

.item-row:last-child {
    border-bottom: none;
}

.item-row:hover {
    background: var(--light-bg);
}

.item-icon {
    width: 50px;
    height: 50px;
    background: var(--light-bg);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    flex-shrink: 0;
    margin-right: 1rem;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.item-description {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.item-meta {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

.item-price {
    font-weight: 600;
    color: var(--success-color);
    font-size: 1.125rem;
    text-align: right;
}

.order-summary {
    background: var(--light-bg);
    border-radius: var(--border-radius);
    padding: 1.5rem;
}

.order-summary h3 {
    color: var(--text-primary);
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.summary-row:last-child {
    border-bottom: none;
    font-weight: 600;
    font-size: 1.125rem;
    color: var(--text-primary);
    padding-top: 1rem;
    margin-top: 0.5rem;
    border-top: 2px solid var(--border-color);
}

.summary-label {
    color: var(--text-secondary);
}

.summary-value {
    color: var(--text-primary);
    font-weight: 500;
}

.payment-info {
    margin-top: 2rem;
}

.payment-info h3 {
    color: var(--text-primary);
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.payment-details {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
}

.payment-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
}

.payment-label {
    color: var(--text-secondary);
    font-weight: 500;
}

.payment-value {
    color: var(--text-primary);
}

.breadcrumb-nav {
    background: var(--light-bg);
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-color);
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item a {
    color: var(--primary-color);
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--text-secondary);
}

@media (max-width: 768px) {
    .order-hero {
        padding: 1.5rem 0;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-actions {
        width: 100%;
        justify-content: flex-start;
    }
    
    .item-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .item-icon {
        margin-right: 0;
    }
    
    .item-price {
        text-align: left;
        align-self: flex-end;
    }
    
    .summary-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .payment-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
}
</style>
@endpush

@section('content')
<!-- Breadcrumb -->
<section class="breadcrumb-nav">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Orders</a></li>
                <li class="breadcrumb-item active" aria-current="page">Order #{{ $order->order_number ?? $order->id }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Hero Section -->
<section class="order-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="display-6 fw-bold mb-2">Order Details</h1>
            <p class="lead mb-0">Order #{{ $order->order_number ?? $order->id }}</p>
        </div>
    </div>
</section>

<!-- Order Container -->
<section class="order-container">
    <div class="container">
        <div class="order-card">
            <!-- Order Header -->
            <div class="order-header">
                <div class="order-info">
                    <h2>Order #{{ $order->order_number ?? $order->id }}</h2>
                    <div class="order-meta">
                        <div>Placed on {{ $order->created_at->format('F d, Y \\a\\t g:i A') }}</div>
                        @if($order->payment)
                            <div>Payment Method: {{ ucfirst($order->payment->payment_method ?? 'N/A') }}</div>
                        @endif
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end gap-2">
                    <span class="order-status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <div class="order-actions">
                        @if($order->status === 'completed')
                            <a href="{{ route('customer.orders.invoice', $order->id) }}" class="action-btn">
                                <i class="bi bi-receipt"></i> View Invoice
                            </a>
                            <a href="{{ route('customer.orders.download.invoice', $order->id) }}" class="action-btn">
                                <i class="bi bi-download"></i> Download
                            </a>
                        @endif
                        @if($order->status === 'pending')
                            <button type="button" class="action-btn btn-danger" onclick="cancelOrder({{ $order->id }})">
                                <i class="bi bi-x-circle"></i> Cancel Order
                            </button>
                        @endif
                        <a href="{{ route('customer.orders.index') }}" class="action-btn">
                            <i class="bi bi-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Body -->
            <div class="order-body">
                <!-- Order Items -->
                <div class="order-items">
                    <h3>Order Items</h3>
                    <div class="item-list">
                        @if($order->items && $order->items->count() > 0)
                            @foreach($order->items as $item)
                                <div class="item-row">
                                    <div class="item-icon">
                                        @if($item->course_id)
                                            <i class="bi bi-play-circle fs-4"></i>
                                        @elseif($item->subscription_id)
                                            <i class="bi bi-star fs-4"></i>
                                        @else
                                            <i class="bi bi-box fs-4"></i>
                                        @endif
                                    </div>
                                    <div class="item-details">
                                        <div class="item-name">
                                            @if($item->course)
                                                {{ $item->course->title }}
                                            @elseif($item->subscription)
                                                {{ $item->subscription->name }} Plan
                                            @else
                                                {{ $item->name ?? 'Order Item' }}
                                            @endif
                                        </div>
                                        <div class="item-description">
                                            @if($item->course)
                                                Course by {{ $item->course->instructor->name ?? 'Unknown Instructor' }}
                                            @elseif($item->subscription)
                                                {{ $item->subscription->description ?? 'Subscription Plan' }}
                                            @else
                                                {{ $item->description ?? 'Product item' }}
                                            @endif
                                        </div>
                                        <div class="item-meta">
                                            @if($item->course_id)
                                                Type: Course
                                            @elseif($item->subscription_id)
                                                Type: Subscription
                                            @else
                                                Type: Product
                                            @endif
                                            • Quantity: {{ $item->quantity ?? 1 }}
                                        </div>
                                    </div>
                                    <div class="item-price">
                                        ${{ number_format($item->price ?? 0, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="item-row">
                                <div class="item-icon">
                                    <i class="bi bi-box fs-4"></i>
                                </div>
                                <div class="item-details">
                                    <div class="item-name">Order Items</div>
                                    <div class="item-description">Order details not available</div>
                                    <div class="item-meta">Type: Order • Quantity: 1</div>
                                </div>
                                <div class="item-price">
                                    ${{ number_format($order->total ?? 0, 2) }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <!-- Payment Information -->
                        <div class="payment-info">
                            <h3>Payment Information</h3>
                            <div class="payment-details">
                                @if($order->payment)
                                    <div class="payment-row">
                                        <span class="payment-label">Payment Method:</span>
                                        <span class="payment-value">{{ ucfirst($order->payment->payment_method ?? 'N/A') }}</span>
                                    </div>
                                    <div class="payment-row">
                                        <span class="payment-label">Transaction ID:</span>
                                        <span class="payment-value">{{ $order->payment->transaction_id ?? 'N/A' }}</span>
                                    </div>
                                    <div class="payment-row">
                                        <span class="payment-label">Payment Status:</span>
                                        <span class="payment-value">
                                            <span class="badge bg-{{ $order->payment->status === 'completed' ? 'success' : ($order->payment->status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($order->payment->status ?? 'Unknown') }}
                                            </span>
                                        </span>
                                    </div>
                                    @if($order->payment->paid_at)
                                        <div class="payment-row">
                                            <span class="payment-label">Paid At:</span>
                                            <span class="payment-value">{{ $order->payment->paid_at->format('M d, Y g:i A') }}</span>
                                        </div>
                                    @endif
                                @else
                                    <div class="payment-row">
                                        <span class="payment-label">Payment Status:</span>
                                        <span class="payment-value">No payment information available</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Order Summary -->
                        <div class="order-summary">
                            <h3>Order Summary</h3>
                            @if($order->items && $order->items->count() > 0)
                                <div class="summary-row">
                                    <span class="summary-label">Subtotal:</span>
                                    <span class="summary-value">${{ number_format($order->items->sum('price'), 2) }}</span>
                                </div>
                                @if($order->tax_amount > 0)
                                    <div class="summary-row">
                                        <span class="summary-label">Tax:</span>
                                        <span class="summary-value">${{ number_format($order->tax_amount, 2) }}</span>
                                    </div>
                                @endif
                                @if($order->discount_amount > 0)
                                    <div class="summary-row">
                                        <span class="summary-label">Discount:</span>
                                        <span class="summary-value">-${{ number_format($order->discount_amount, 2) }}</span>
                                    </div>
                                @endif
                            @endif
                            <div class="summary-row">
                                <span class="summary-label">Total:</span>
                                <span class="summary-value">${{ number_format($order->total ?? 0, 2) }}</span>
                            </div>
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
function cancelOrder(orderId) {
    if (!confirm('Are you sure you want to cancel this order?')) {
        return;
    }
    
    fetch(`/customer/orders/${orderId}/cancel`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showToast(data.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('An error occurred. Please try again.', 'error');
    });
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        transform: translateX(100%);
        transition: all 0.3s ease;
        border-left: 4px solid ${type === 'success' ? '#10b981' : '#ef4444'};
    `;
    
    toast.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: #64748b; cursor: pointer; margin-left: auto;">
                <i class="bi bi-x"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}
</script>
@endpush