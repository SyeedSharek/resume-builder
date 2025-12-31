@extends('backend.admin.layouts.app')

@section('title', 'Edit Subscription')

@section('content')
<div class="page-header mt-5">
    <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center">
        <div>
            <h1 class="page-title text-white">Edit Subscription</h1>
            <p class="page-subtitle text-white">Update subscription details.</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-2"></i>Back to Subscriptions
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">User</label>
                            <select name="user_id" class="form-select" required>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $subscription->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Plan</label>
                            <select name="plan_id" class="form-select" required>
                                @foreach($plans as $plan)
                                <option value="{{ $plan->id }}" {{ $subscription->plan_id == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }} - ${{ number_format($plan->price, 2) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $subscription->start_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $subscription->end_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $subscription->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $subscription->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="expired" {{ $subscription->status === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ $subscription->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Gateway</label>
                            <input type="text" name="payment_gateway" class="form-control" value="{{ old('payment_gateway', $subscription->payment_gateway) }}" placeholder="e.g., stripe, paypal">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="auto_renew" class="form-check-input" value="1" {{ old('auto_renew', $subscription->auto_renew) ? 'checked' : '' }}>
                                <label class="form-check-label">Auto Renew</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Subscription</button>
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection