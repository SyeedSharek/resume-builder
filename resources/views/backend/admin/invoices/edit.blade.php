{{-- 
    Edit Invoice Page
    Form to edit invoice information with validation and status management
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Edit Invoice')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/backend-admin.css') }}">
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
            <div class="mb-3 mb-sm-0">
                <h1 class="page-title-admin">Edit Invoice</h1>
                <p class="page-subtitle-admin">Update invoice information and status</p>
            </div>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Invoices
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">Invoice Information</h5>
                </div>
                <div class="card-body-admin">
                    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" id="invoice-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Customer</label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" required>
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id', $invoice->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Related Order</label>
                                    <select class="form-select @error('order_id') is-invalid @enderror" name="order_id">
                                        <option value="">No Related Order</option>
                                        @foreach($orders as $order)
                                            <option value="{{ $order->id }}" {{ old('order_id', $invoice->order_id) == $order->id ? 'selected' : '' }}>
                                                Order #{{ $order->id }} - ${{ number_format($order->total, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('order_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                               name="amount" value="{{ old('amount', $invoice->amount) }}" required id="amount-input">
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Tax Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" class="form-control @error('tax_amount') is-invalid @enderror" 
                                               name="tax_amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" id="tax-input">
                                        @error('tax_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Total Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="text" class="form-control" id="total-display" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status">
                                        <option value="pending" {{ old('status', $invoice->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="overdue" {{ old('status', $invoice->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                        <option value="cancelled" {{ old('status', $invoice->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Due Date</label>
                                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                           name="due_date" value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      name="notes" rows="3" placeholder="Additional notes or payment terms...">{{ old('notes', $invoice->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Invoice</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-admin">
                <div class="card-header-admin">
                    <h5 class="card-title-admin">Invoice Details</h5>
                </div>
                <div class="card-body-admin">
                    <div class="invoice-info">
                        <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
                        <p><strong>Created:</strong> {{ $invoice->created_at->format('M d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $invoice->updated_at->format('M d, Y') }}</p>
                        @if($invoice->paid_at)
                            <p><strong>Paid On:</strong> {{ $invoice->paid_at->format('M d, Y H:i') }}</p>
                        @endif
                        <p><strong>Current Status:</strong> 
                            <span class="badge bg-{{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span>
                        </p>
                    </div>

                    @if($invoice->status === 'pending')
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-clock"></i>
                            <strong>Pending Payment</strong><br>
                            This invoice is awaiting payment from the customer.
                        </div>
                    @elseif($invoice->status === 'paid')
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle"></i>
                            <strong>Payment Received</strong><br>
                            This invoice has been paid in full.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount-input');
        const taxInput = document.getElementById('tax-input');
        const totalDisplay = document.getElementById('total-display');

        function calculateTotal() {
            const amount = parseFloat(amountInput.value) || 0;
            const tax = parseFloat(taxInput.value) || 0;
            const total = amount + tax;
            totalDisplay.value = total.toFixed(2);
        }

        amountInput.addEventListener('input', calculateTotal);
        taxInput.addEventListener('input', calculateTotal);
        
        // Initial calculation
        calculateTotal();
    });
</script>
@endpush
@endsection