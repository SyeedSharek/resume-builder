@extends('frontend.layout.app')

@section('title', 'My Orders')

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

.orders-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
}

.orders-hero::before {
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

.stats-section {
    background: var(--light-bg);
    padding: 2rem 0;
    border-bottom: 1px solid var(--border-color);
}

.stat-item {
    text-align: center;
    padding: 1rem;
    opacity: 0;
    transform: translateY(20px);
    transition: var(--transition);
}

.stat-item.fade-in {
    opacity: 1;
    transform: translateY(0);
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    display: block;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.filters-section {
    background: white;
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    z-index: 100;
}

.search-form {
    background: white;
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--shadow);
    margin-bottom: 1.5rem;
}

.search-input-group {
    position: relative;
}

.search-input {
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 0.75rem 0.75rem 0.75rem 2.5rem;
    font-size: 1rem;
    transition: var(--transition);
    width: 100%;
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

.search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
    z-index: 3;
}

.filter-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.filter-select {
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 0.5rem 1rem;
    background: white;
    color: var(--text-primary);
    min-width: 150px;
}

.btn-filter {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius);
    font-weight: 500;
    transition: var(--transition);
}

.btn-filter:hover {
    background: var(--primary-dark);
}

.orders-container {
    padding: 2rem 0;
}

.orders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.order-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.order-number {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.order-date {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.order-status {
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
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

.order-items {
    margin: 1rem 0;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}

.order-item:last-child {
    border-bottom: none;
}

.item-icon {
    width: 40px;
    height: 40px;
    background: var(--light-bg);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    flex-shrink: 0;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.item-type {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.item-price {
    font-weight: 600;
    color: var(--success-color);
}

.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.order-total {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-primary);
}

.order-actions {
    display: flex;
    gap: 0.5rem;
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
}

.action-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    text-decoration: none;
}

.action-btn.btn-danger:hover {
    background: var(--danger-color);
    border-color: var(--danger-color);
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1rem;
    box-shadow: var(--shadow-lg);
    z-index: 9999;
    transform: translateX(100%);
    transition: var(--transition);
}

.toast.show {
    transform: translateX(0);
}

.toast-success {
    border-left: 4px solid var(--success-color);
}

.toast-error {
    border-left: 4px solid var(--danger-color);
}

@media (max-width: 768px) {
    .orders-hero {
        padding: 2rem 0;
    }
    
    .search-form {
        padding: 1rem;
    }
    
    .filter-controls {
        justify-content: center;
    }
    
    .orders-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .order-card {
        padding: 1rem;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="orders-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">My Orders</h1>
            <p class="lead mb-0">Track your purchases and manage your orders</p>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($totalOrders ?? 0) }}</span>
                    <span class="stat-label">Total Orders</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($completedOrders ?? 0) }}</span>
                    <span class="stat-label">Completed</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($pendingOrders ?? 0) }}</span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">${{ number_format($totalSpent ?? 0, 2) }}</span>
                    <span class="stat-label">Total Spent</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section">
    <div class="container">
        <!-- Search Form -->
        <form class="search-form" method="GET" action="{{ route('customer.orders.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="search-input-group">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" 
                               name="search" 
                               class="form-control search-input" 
                               placeholder="Search orders by number or item"
                               value="{{ request('search') }}"
                               autocomplete="off">
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="date" 
                           name="date_from" 
                           class="form-control search-input" 
                           placeholder="From Date"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" 
                           name="date_to" 
                           class="form-control search-input" 
                           placeholder="To Date"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select search-input">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-filter w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </form>

        <!-- Filter Controls -->
        <div class="filter-controls">
            <div class="filter-group">
                <select name="type" class="filter-select" onchange="applyFilter(this)">
                    <option value="">All Types</option>
                    <option value="course" {{ request('type') == 'course' ? 'selected' : '' }}>Courses</option>
                    <option value="subscription" {{ request('type') == 'subscription' ? 'selected' : '' }}>Subscriptions</option>
                </select>
                
                <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                    <i class="bi bi-x-circle"></i> Clear
                </button>
            </div>
            
            <div class="filter-group">
                <select name="sort" class="filter-select" onchange="applySort(this)">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="amount_high" {{ request('sort') == 'amount_high' ? 'selected' : '' }}>Amount: High to Low</option>
                    <option value="amount_low" {{ request('sort') == 'amount_low' ? 'selected' : '' }}>Amount: Low to High</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Orders Container -->
<section class="orders-container">
    <div class="container">
        @if(isset($orders) && $orders->count() > 0)
            <div class="orders-grid">
                @foreach($orders as $order)
                    <div class="order-card" data-order-id="{{ $order->id }}">
                        <!-- Order Header -->
                        <div class="order-header">
                            <div>
                                <div class="order-number">
                                    <a href="{{ route('customer.orders.show', $order->id) }}" class="text-decoration-none">
                                        Order #{{ $order->order_number ?? $order->id }}
                                    </a>
                                </div>
                                <div class="order-date">{{ $order->created_at->format('M d, Y \\a\\t g:i A') }}</div>
                            </div>
                            <span class="order-status status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <!-- Order Items -->
                        <div class="order-items">
                            @if($order->items && $order->items->count() > 0)
                                @foreach($order->items->take(3) as $item)
                                    <div class="order-item">
                                        <div class="item-icon">
                                            @if($item->course_id)
                                                <i class="bi bi-play-circle"></i>
                                            @elseif($item->subscription_id)
                                                <i class="bi bi-star"></i>
                                            @else
                                                <i class="bi bi-box"></i>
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
                                            <div class="item-type">
                                                @if($item->course_id)
                                                    Course
                                                @elseif($item->subscription_id)
                                                    Subscription
                                                @else
                                                    Item
                                                @endif
                                            </div>
                                        </div>
                                        <div class="item-price">
                                            ${{ number_format($item->price ?? 0, 2) }}
                                        </div>
                                    </div>
                                @endforeach
                                @if($order->items->count() > 3)
                                    <div class="text-center text-muted small mt-2">
                                        +{{ $order->items->count() - 3 }} more items
                                    </div>
                                @endif
                            @else
                                <div class="order-item">
                                    <div class="item-icon">
                                        <i class="bi bi-box"></i>
                                    </div>
                                    <div class="item-details">
                                        <div class="item-name">Order Items</div>
                                        <div class="item-type">Multiple Items</div>
                                    </div>
                                    <div class="item-price">
                                        ${{ number_format($order->total_amount ?? 0, 2) }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Order Footer -->
                        <div class="order-footer">
                            <div class="order-total">
                                Total: ${{ number_format($order->total_amount ?? 0, 2) }}
                            </div>
                            <div class="order-actions">
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="action-btn">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                @if($order->status === 'completed')
                                    <a href="{{ route('customer.orders.invoice', $order->id) }}" class="action-btn">
                                        <i class="bi bi-receipt"></i> Invoice
                                    </a>
                                @endif
                                @if($order->status === 'pending')
                                    <button type="button" class="action-btn btn-danger" onclick="cancelOrder({{ $order->id }})">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-bag"></i>
                <h3>No orders found</h3>
                <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
class OrderManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.animateElements();
    }

    setupEventListeners() {
        // Search form auto-submit on filter change
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', () => {
                this.applyFilters();
            });
        });
    }

    applyFilters() {
        const form = document.querySelector('.search-form');
        if (form) {
            form.submit();
        }
    }

    animateElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.stat-item, .order-card').forEach(el => {
            observer.observe(el);
        });
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}"></i>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
}

// Global Functions
function applyFilter(select) {
    const url = new URL(window.location);
    if (select.value) {
        url.searchParams.set(select.name, select.value);
    } else {
        url.searchParams.delete(select.name);
    }
    window.location.href = url.toString();
}

function applySort(select) {
    const url = new URL(window.location);
    url.searchParams.set('sort', select.value);
    window.location.href = url.toString();
}

function clearFilters() {
    window.location.href = '{{ route("customer.orders.index") }}';
}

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
            window.orderManager.showToast(data.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            window.orderManager.showToast(data.message, 'error');
        }
    })
    .catch(error => {
        window.orderManager.showToast('An error occurred. Please try again.', 'error');
    });
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.orderManager = new OrderManager();
});ion.href = '{{ route("customer.orders.index") }}';
}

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
            window.orderManager.showToast(data.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            window.orderManager.showToast(data.message, 'error');
        }
    })
    .catch(error => {
        window.orderManager.showToast('An error occurred. Please try again.', 'error');
    });
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.orderManager = new OrderManager();
});
</script>
@endpush