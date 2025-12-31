@extends('backend.admin.layouts.app')

@section('title', 'Edit Revenue Record')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between">
                <h4 class="mb-3 mb-sm-0">Edit Revenue Record</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.revenue.index') }}">Revenue</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Revenue Record #{{ $revenue->id }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.revenue.update', $revenue) }}" method="POST" id="revenueForm">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="user_id" class="form-label">User</label>
                                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                                        <option value="">Select User (Optional)</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id', $revenue->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="source_type" class="form-label">Source Type <span class="text-danger">*</span></label>
                                    <select name="source_type" id="source_type" class="form-select @error('source_type') is-invalid @enderror" required>
                                        <option value="">Select Source Type</option>
                                        <option value="subscription" {{ old('source_type', $revenue->source_type) == 'subscription' ? 'selected' : '' }}>Subscription</option>
                                        <option value="course" {{ old('source_type', $revenue->source_type) == 'course' ? 'selected' : '' }}>Course</option>
                                        <option value="job_posting" {{ old('source_type', $revenue->source_type) == 'job_posting' ? 'selected' : '' }}>Job Posting</option>
                                        <option value="commission" {{ old('source_type', $revenue->source_type) == 'commission' ? 'selected' : '' }}>Commission</option>
                                        <option value="other" {{ old('source_type', $revenue->source_type) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('source_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="source_id" class="form-label">Source ID</label>
                                    <input type="number" name="source_id" id="source_id" class="form-control @error('source_id') is-invalid @enderror" value="{{ old('source_id', $revenue->source_id) }}" placeholder="Related record ID">
                                    @error('source_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $revenue->amount) }}" step="0.01" min="0" required placeholder="0.00">
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="currency" class="form-label">Currency <span class="text-danger">*</span></label>
                                    <select name="currency" id="currency" class="form-select @error('currency') is-invalid @enderror" required>
                                        <option value="USD" {{ old('currency', $revenue->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                        <option value="EUR" {{ old('currency', $revenue->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                        <option value="GBP" {{ old('currency', $revenue->currency) == 'GBP' ? 'selected' : '' }}>GBP</option>
                                    </select>
                                    @error('currency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="commission_rate" class="form-label">Commission Rate (%)</label>
                                    <input type="number" name="commission_rate" id="commission_rate" class="form-control @error('commission_rate') is-invalid @enderror" value="{{ old('commission_rate', $revenue->commission_rate) }}" step="0.01" min="0" max="100" placeholder="0.00">
                                    @error('commission_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method</label>
                                    <input type="text" name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" value="{{ old('payment_method', $revenue->payment_method) }}" placeholder="e.g., Stripe, PayPal">
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="transaction_id" class="form-label">Transaction ID</label>
                                    <input type="text" name="transaction_id" id="transaction_id" class="form-control @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id', $revenue->transaction_id) }}" placeholder="External transaction reference">
                                    @error('transaction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('status', $revenue->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="completed" {{ old('status', $revenue->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="failed" {{ old('status', $revenue->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                                        <option value="refunded" {{ old('status', $revenue->status) == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="revenue_date" class="form-label">Revenue Date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="revenue_date" id="revenue_date" class="form-control @error('revenue_date') is-invalid @enderror" value="{{ old('revenue_date', $revenue->revenue_date->format('Y-m-d\TH:i')) }}" required>
                                    @error('revenue_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Additional details about this revenue record">{{ old('description', $revenue->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i> Update Revenue Record
                                    </button>
                                    <a href="{{ route('admin.revenue.show', $revenue) }}" class="btn btn-info">
                                        <i class="bi bi-eye me-1"></i> View Details
                                    </a>
                                    <a href="{{ route('admin.revenue.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle me-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection