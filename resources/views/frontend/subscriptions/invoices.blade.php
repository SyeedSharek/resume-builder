@extends('frontend.layout.app')

@section('title', 'Invoices')
@section('description', 'Download your invoices and receipts')

@push('styles')
<style>
.invoice-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.invoice-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.invoice-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.invoice-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.invoice-info {
    flex: 1;
}

.invoice-info h6 {
    margin: 0 0 8px 0;
    font-weight: 600;
    color: #2c3e50;
}

.invoice-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 5px;
}

.invoice-meta span {
    font-size: 14px;
    color: #6c757d;
}

.invoice-amount {
    font-size: 20px;
    font-weight: 700;
    color: #2c3e50;
    margin-right: 20px;
}

.invoice-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.invoice-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 20px;
    color: white;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.btn-download {
    background: #28a745;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-download:hover {
    background: #218838;
    color: white;
    transform: translateY(-1px);
}

.btn-view {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-view:hover {
    background: #5a6fd8;
    color: white;
    transform: translateY(-1px);
}

.empty-state {
    text-align: center;
    padding: 60px 30px;
}

.empty-icon {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 30px;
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
<section class="invoice-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Invoices & Receipts</h1>
            </div>
        </div>

        @if($orders->count() > 0)
        <!-- Summary Stats -->
        <div class="summary-stats">
            <div class="stat-card">
                <div class="stat-value">${{ number_format($orders->sum('total'), 2) }}</div>
                <div class="stat-label">Total Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $orders->count() }}</div>
                <div class="stat-label">Total Invoices</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $orders->where('created_at', '>=', now()->startOfYear())->count() }}</div>
                <div class="stat-label">This Year</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $orders->where('created_at', '>=', now()->startOfMonth())->count() }}</div>
                <div class="stat-label">This Month</div>
            </div>
        </div>

        <!-- Invoice List -->
        <div class="invoice-card">
            @foreach($orders as $order)
            <div class="invoice-item">
                <div class="invoice-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div class="invoice-info">
                    <h6>Invoice #{{ $order->order_number }}</h6>
                    <div class="invoice-meta">
                        <span><i class="fas fa-calendar me-1"></i>{{ $order->created_at->format('M d, Y') }}</span>
                        <span><i class="fas fa-tag me-1"></i>{{ $order->plan->name }} Plan</span>
                        <span><i class="fas fa-credit-card me-1"></i>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                    </div>
                    <small class="text-muted">
                        @if($order->paid_at)
                            Paid on {{ $order->paid_at->format('M d, Y \a\t h:i A') }}
                        @else
                            Payment {{ $order->status }}
                        @endif
                    </small>
                </div>

                <div class="invoice-amount">
                    ${{ number_format($order->total, 2) }}
                </div>

                <div class="invoice-actions">
                    <a href="{{ route('customer.subscriptions.invoices.download', $order) }}" 
                       class="btn-download">
                        <i class="fas fa-download me-1"></i>Download PDF
                    </a>
                    
                    <a href="#" class="btn-view" onclick="viewInvoice({{ $order->id }})">
                        <i class="fas fa-eye me-1"></i>View
                    </a>
                </div>
            </div>
            @endforeach

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        </div>
        @else
        <div class="invoice-card empty-state">
            <div class="empty-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <h3>No Invoices Found</h3>
            <p class="text-muted mb-4">You don't have any invoices yet. Make a purchase to see your invoices here.</p>
            <a href="{{ route('pricing.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-cart me-2"></i>Choose a Plan
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Invoice Preview Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="invoiceContent">
                <!-- Invoice content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="downloadCurrentInvoice()">
                    <i class="fas fa-download me-2"></i>Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentInvoiceId = null;

function viewInvoice(invoiceId) {
    currentInvoiceId = invoiceId;
    
    // Show loading state
    document.getElementById('invoiceContent').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading invoice...</p>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
    modal.show();
    
    // Simulate loading invoice content
    setTimeout(() => {
        document.getElementById('invoiceContent').innerHTML = `
            <div class="invoice-preview">
                <div class="text-center mb-4">
                    <h3>Resume Builder Pro</h3>
                    <p class="text-muted">Invoice #ORD-2025-${invoiceId.toString().padStart(6, '0')}</p>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Bill To:</h6>
                        <p class="mb-0">{{ auth()->user()->name ?? 'Customer' }}</p>
                        <p class="mb-0">{{ auth()->user()->email ?? 'customer@example.com' }}</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Invoice Date:</h6>
                        <p class="mb-0">${new Date().toLocaleDateString()}</p>
                    </div>
                </div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Premium Plan Subscription</td>
                            <td>$29.00</td>
                        </tr>
                        <tr>
                            <td>Tax (10%)</td>
                            <td>$2.90</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th>$31.90</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        `;
    }, 1000);
}

function downloadCurrentInvoice() {
    if (currentInvoiceId) {
        window.location.href = `/customer/subscriptions/invoices/${currentInvoiceId}/download`;
    }
}
</script>
@endsection