@extends('frontend.layout.app')

@section('title', 'Invoice')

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

.invoice-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
}

.invoice-hero::before {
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

.invoice-container {
    padding: 2rem 0;
}

.invoice-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    margin-bottom: 2rem;
    overflow: hidden;
}

.invoice-header {
    background: var(--light-bg);
    padding: 2rem;
    border-bottom: 1px solid var(--border-color);
}

.invoice-title {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.company-info h1 {
    color: var(--primary-color);
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
}

.company-tagline {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.invoice-number {
    text-align: right;
}

.invoice-number h2 {
    color: var(--text-primary);
    font-size: 1.5rem;
    margin: 0;
}

.invoice-date {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.invoice-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.bill-to, .invoice-info {
    background: white;
    padding: 1.5rem;
    border-radius: var(--border-radius);
    border: 1px solid var(--border-color);
}

.section-title {
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 1.125rem;
}

.customer-info, .invoice-meta {
    color: var(--text-secondary);
    line-height: 1.6;
}

.customer-name {
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.invoice-body {
    padding: 2rem;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 2rem;
}

.items-table th {
    background: var(--light-bg);
    color: var(--text-primary);
    font-weight: 600;
    padding: 1rem;
    text-align: left;
    border-bottom: 2px solid var(--border-color);
}

.items-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-secondary);
}

.items-table tr:hover {
    background: var(--light-bg);
}

.item-name {
    color: var(--text-primary);
    font-weight: 500;
}

.item-description {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.item-type {
    display: inline-block;
    background: var(--primary-color);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

.price-cell {
    text-align: right;
    font-weight: 600;
    color: var(--text-primary);
}

.invoice-summary {
    display: flex;
    justify-content: flex-end;
    margin-top: 2rem;
}

.summary-table {
    min-width: 300px;
}

.summary-table td {
    padding: 0.75rem 1rem;
    border: none;
}

.summary-table .summary-label {
    color: var(--text-secondary);
    font-weight: 500;
}

.summary-table .summary-value {
    color: var(--text-primary);
    font-weight: 600;
    text-align: right;
}

.summary-table .total-row {
    border-top: 2px solid var(--border-color);
    background: var(--light-bg);
}

.summary-table .total-row td {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-primary);
}

.invoice-footer {
    background: var(--light-bg);
    padding: 2rem;
    border-top: 1px solid var(--border-color);
    text-align: center;
}

.payment-info {
    margin-bottom: 1.5rem;
}

.payment-status {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.875rem;
}

.status-paid {
    background: var(--success-color);
    color: white;
}

.status-pending {
    background: var(--warning-color);
    color: white;
}

.status-failed {
    background: var(--danger-color);
    color: white;
}

.invoice-notes {
    color: var(--text-secondary);
    font-size: 0.875rem;
    line-height: 1.6;
    margin-top: 1rem;
}

.invoice-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.action-btn {
    padding: 0.75rem 1.5rem;
    border: 1px solid var(--border-color);
    background: white;
    color: var(--text-secondary);
    border-radius: var(--border-radius);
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

@media print {
    .invoice-actions,
    .breadcrumb-nav,
    .invoice-hero {
        display: none !important;
    }
    
    .invoice-container {
        padding: 0;
    }
    
    .invoice-card {
        box-shadow: none;
        border: none;
    }
}

@media (max-width: 768px) {
    .invoice-hero {
        padding: 1.5rem 0;
    }
    
    .invoice-header {
        padding: 1rem;
    }
    
    .invoice-title {
        flex-direction: column;
        text-align: center;
    }
    
    .invoice-number {
        text-align: center;
    }
    
    .invoice-details {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .invoice-body {
        padding: 1rem;
    }
    
    .items-table {
        font-size: 0.875rem;
    }
    
    .items-table th,
    .items-table td {
        padding: 0.5rem;
    }
    
    .invoice-summary {
        justify-content: center;
    }
    
    .invoice-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .action-btn {
        width: 100%;
        max-width: 200px;
        justify-content: center;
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
                <li class="breadcrumb-item"><a href="{{ route('customer.orders.show', $order->id) }}">Order #{{ $order->order_number ?? $order->id }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Invoice</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Hero Section -->
<section class="invoice-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-6 fw-bold mb-2">Invoice</h1>
            <p class="lead mb-0">Order #{{ $order->order_number ?? $order->id }}</p>
        </div>
    </div>
</section>

<!-- Invoice Actions -->
<section class="invoice-container">
    <div class="container">
        <div class="invoice-actions">
            <button type="button" class="action-btn" onclick="window.print()">
                <i class="bi bi-printer"></i> Print Invoice
            </button>
            <a href="{{ route('customer.orders.download.invoice', $order->id) }}" class="action-btn btn-primary">
                <i class="bi bi-download"></i> Download PDF
            </a>
            <a href="{{ route('customer.orders.show', $order->id) }}" class="action-btn">
                <i class="bi bi-arrow-left"></i> Back to Order
            </a>
        </div>

        <div class="invoice-card">
            <!-- Invoice Header -->
            <div class="invoice-header">
                <div class="invoice-title">
                    <div class="company-info">
                        <h1>TalentHub</h1>
                        <div class="company-tagline">AI-Powered Career Development Platform</div>
                    </div>
                    <div class="invoice-number">
                        <h2>INVOICE</h2>
                        <div class="invoice-date">{{ $order->created_at->format('F d, Y') }}</div>
                    </div>
                </div>

                <div class="invoice-details">
                    <div class="bill-to">
                        <div class="section-title">Bill To:</div>
                        <div class="customer-info">
                            <div class="customer-name">{{ $order->user->name ?? 'Customer' }}</div>
                            <div>{{ $order->user->email ?? 'N/A' }}</div>
                            @if($order->user->phone)
                                <div>{{ $order->user->phone }}</div>
                            @endif
                            @if($order->billing_address)
                                <div style="margin-top: 0.5rem;">
                                    {!! nl2br(e($order->billing_address)) !!}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="invoice-info">
                        <div class="section-title">Invoice Details:</div>
                        <div class="invoice-meta">
                            <div><strong>Invoice #:</strong> INV-{{ $order->order_number ?? $order->id }}</div>
                            <div><strong>Order #:</strong> {{ $order->order_number ?? $order->id }}</div>
                            <div><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</div>
                            <div><strong>Due Date:</strong> {{ $order->created_at->format('M d, Y') }}</div>
                            @if($order->payment)
                                <div><strong>Payment Method:</strong> {{ ucfirst($order->payment->payment_method ?? 'N/A') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Body -->
            <div class="invoice-body">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($order->items && $order->items->count() > 0)
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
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
                                    </td>
                                    <td>
                                        <span class="item-type">
                                            @if($item->course_id)
                                                Course
                                            @elseif($item->subscription_id)
                                                Subscription
                                            @else
                                                Product
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ $item->quantity ?? 1 }}</td>
                                    <td class="price-cell">${{ number_format($item->price ?? 0, 2) }}</td>
                                    <td class="price-cell">${{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 2) }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>
                                    <div class="item-name">Order Items</div>
                                    <div class="item-description">Order details not available</div>
                                </td>
                                <td><span class="item-type">Order</span></td>
                                <td>1</td>
                                <td class="price-cell">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                                <td class="price-cell">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <!-- Invoice Summary -->
                <div class="invoice-summary">
                    <table class="summary-table">
                        @if($order->items && $order->items->count() > 0)
                            <tr>
                                <td class="summary-label">Subtotal:</td>
                                <td class="summary-value">${{ number_format($order->items->sum(function($item) { return ($item->price ?? 0) * ($item->quantity ?? 1); }), 2) }}</td>
                            </tr>
                            @if($order->tax_amount > 0)
                                <tr>
                                    <td class="summary-label">Tax:</td>
                                    <td class="summary-value">${{ number_format($order->tax_amount, 2) }}</td>
                                </tr>
                            @endif
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td class="summary-label">Discount:</td>
                                    <td class="summary-value">-${{ number_format($order->discount_amount, 2) }}</td>
                                </tr>
                            @endif
                        @endif
                        <tr class="total-row">
                            <td class="summary-label">Total:</td>
                            <td class="summary-value">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Invoice Footer -->
            <div class="invoice-footer">
                <div class="payment-info">
                    <div style="margin-bottom: 1rem;">
                        <strong>Payment Status:</strong>
                        @if($order->payment)
                            <span class="payment-status status-{{ $order->payment->status === 'completed' ? 'paid' : ($order->payment->status === 'pending' ? 'pending' : 'failed') }}">
                                {{ $order->payment->status === 'completed' ? 'PAID' : strtoupper($order->payment->status ?? 'Unknown') }}
                            </span>
                        @else
                            <span class="payment-status status-pending">PENDING</span>
                        @endif
                    </div>
                    
                    @if($order->payment && $order->payment->paid_at)
                        <div>
                            <strong>Payment Date:</strong> {{ $order->payment->paid_at->format('F d, Y g:i A') }}
                        </div>
                    @endif
                    
                    @if($order->payment && $order->payment->transaction_id)
                        <div>
                            <strong>Transaction ID:</strong> {{ $order->payment->transaction_id }}
                        </div>
                    @endif
                </div>

                <div class="invoice-notes">
                    <strong>Thank you for your business!</strong><br>
                    This invoice was generated automatically by TalentHub. If you have any questions about this invoice, 
                    please contact our support team at support@talenthub.com or visit our help center.
                    <br><br>
                    <strong>Terms & Conditions:</strong> Payment is due immediately upon receipt. 
                    All sales are final. Digital products are delivered instantly upon successful payment.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Auto-print functionality for direct print requests
if (window.location.search.includes('print=true')) {
    window.onload = function() {
        window.print();
    };
}

// Enhanced print styling
function printInvoice() {
    window.print();
}

// Download functionality
function downloadInvoice() {
    window.location.href = '{{ route("customer.orders.download.invoice", $order->id) }}';
}
</script>
@endpush