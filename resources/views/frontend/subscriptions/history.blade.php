@extends('frontend.layout.app')

@section('title', 'Subscription History')
@section('description', 'View your subscription history')

@push('styles')
<style>
.history-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.history-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.subscription-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.subscription-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.subscription-info {
    flex: 1;
}

.subscription-info h6 {
    margin: 0 0 8px 0;
    font-weight: 600;
    color: #2c3e50;
}

.subscription-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 5px;
}

.subscription-meta span {
    font-size: 14px;
    color: #6c757d;
}

.subscription-price {
    font-size: 20px;
    font-weight: 700;
    color: #2c3e50;
    margin-right: 20px;
}

.subscription-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-expired {
    background: #fff3cd;
    color: #856404;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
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
</style>
@endpush

@section('content')
<section class="history-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Subscription History</h1>
            </div>
        </div>

        @if($subscriptions->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="history-card">
                    @foreach($subscriptions as $subscription)
                    <div class="subscription-item">
                        <div class="subscription-info">
                            <h6>{{ $subscription->plan->name }} Plan</h6>
                            <div class="subscription-meta">
                                <span><i class="fas fa-calendar me-1"></i>{{ $subscription->start_date->format('M d, Y') }} - {{ $subscription->end_date->format('M d, Y') }}</span>
                                <span><i class="fas fa-clock me-1"></i>{{ $subscription->end_date->diffInDays($subscription->start_date) }} days</span>
                                <span><i class="fas fa-receipt me-1"></i>{{ $subscription->order ? $subscription->order->order_number : 'N/A' }}</span>
                            </div>
                            <small class="text-muted">
                                {{ $subscription->isActive() ? 'Currently active' : 'Expired' }}
                            </small>
                        </div>

                        <div class="subscription-price">
                            ${{ $subscription->order ? number_format($subscription->order->total, 2) : '0.00' }}
                        </div>

                        <div class="subscription-actions">
                            <span class="status-badge status-{{ $subscription->status }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                            
                            @if($subscription->order && $subscription->order->status === 'completed')
                            <a href="{{ route('customer.subscriptions.invoices.download', $subscription->order) }}" 
                               class="btn-sm btn-primary">
                                <i class="fas fa-download me-1"></i>Invoice
                            </a>
                            @endif
                            
                            @if($subscription->isActive())
                            <a href="{{ route('customer.subscriptions.current') }}" 
                               class="btn-sm btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $subscriptions->links() }}
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-12">
                <div class="history-card empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>No Subscription History</h3>
                    <p class="text-muted mb-4">You haven't had any subscriptions yet. Start by choosing a plan.</p>
                    <a href="{{ route('pricing.index') }}" class="btn btn-primary">
                        <i class="fas fa-rocket me-2"></i>Choose a Plan
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection