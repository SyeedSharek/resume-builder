@extends('backend.admin.layouts.app')

@section('title', 'Subscription Details')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
        <div class="text-center text-md-start">
            <h1 class="page-title text-white">Subscription Details</h1>
            <p class="page-subtitle text-white">View subscription information and history.</p>
        </div>
        <div class="d-flex gap-2 flex-row">
            <a href="{{ route('admin.subscriptions.edit', $subscription) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Subscription Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">User</label>
                        <div class="fw-medium">{{ $subscription->user->name }}</div>
                        <small class="text-muted">{{ $subscription->user->email }}</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Plan</label>
                        <div class="fw-medium">{{ $subscription->subscriptionPlan->name }}</div>
                        <small class="text-muted">${{ number_format($subscription->subscriptionPlan->price, 2) }}</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Start Date</label>
                        <div class="fw-medium">{{ $subscription->start_date ? $subscription->start_date->format('M d, Y') : 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">End Date</label>
                        <div class="fw-medium">{{ $subscription->end_date ? $subscription->end_date->format('M d, Y') : 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Status</label>
                        <div>
                            <span class="badge bg-{{ $subscription->status === 'active' ? 'success' : ($subscription->status === 'expired' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Auto Renew</label>
                        <div>
                            <span class="badge bg-{{ $subscription->auto_renew ? 'success' : 'secondary' }}">
                                {{ $subscription->auto_renew ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                    </div>
                    @if($subscription->payment_gateway)
                    <div class="col-md-6">
                        <label class="form-label text-muted">Payment Gateway</label>
                        <div class="fw-medium">{{ ucfirst($subscription->payment_gateway) }}</div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <label class="form-label text-muted">Created</label>
                        <div class="fw-medium">{{ $subscription->created_at ? $subscription->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Plan Features</h5>
            </div>
            <div class="card-body">
                @if($subscription->subscriptionPlan->features)
                    <ul class="list-unstyled mb-0">
                        @foreach($subscription->subscriptionPlan->features as $feature)
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>{{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No features listed</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection