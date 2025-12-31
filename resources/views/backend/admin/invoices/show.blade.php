{{-- 
    Invoice Details View Page
    Professional invoice display with customer information and payment details
--}}
@extends('backend.admin.layouts.app')

@section('title', 'Invoice Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/backend-admin.css') }}">
<style>
    .invoice-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px 12px 0 0;
    }
    .invoice-body {
        padding: 2rem;
    }
    .invoice-summary {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        border-left: 4px solid #0d6efd;
    }
    .status-badge-large {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-5 p-5">
    {{-- Page Header --}}
    <div class="page-header-admin">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
            <div class="mb-3 mb-sm-0">
                <h1 class="page-title-admin">Invoice Details</h1>
                <p class="page-subtitle-admin">{{ $invoice->invoice_number }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Invoice
                </a>
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Invoices
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-admin">
                {{-- Invoice Header --}}
                <div class="invoice-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h2 class="mb-1">{{ $invoice->invoice_number }}</h2>
                            <p class="mb-0 opacity-75">Invoice Date: {{ $invoice->created_at->format('F d, Y') }}</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="badge status-badge-large bg-{{ $invoice->status_badge }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Invoice Body --}}
                <div class="invoice-body">
                    <div class="row mb-4">
                        {{-- Customer Information --}}
                        <div class="col-md-6">
                            <h5 class="mb-3">Bill To:</h5>
                            <div class="customer-info">
                                <h6 class="mb-1">{{ $invoice->user->name }}</h6>
                                <p class="text-muted mb-1">{{ $invoice->user->email }}</p>
                                @if($invoice->user->phone)
                                    <p class="text-muted mb-1">{{ $invoice->user->phone }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Invoice Information --}}
                        <div class="col-md-6">
                            <h5 class="mb-3">Invoice Information:</h5>
                            <div class="invoice-meta">
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Invoice Number:</strong></div>
                                    <div class="col-6">{{ $invoice->invoice_number }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Issue Date:</strong></div>
                                    <div class="col-6">{{ $invoice->created_at->format('M d, Y') }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6"><strong>Due Date:</strong></div>
                                    <div class="col-6">{{ $invoice->due_date->format('M d, Y') }}</div>
                                </div>
                                @if($invoice->paid_at)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Paid Date:</strong></div>
                                        <div class="col-6">{{ $invoice->paid_at->format('M d, Y H:i') }}</div>
                                    </div>
                                @endif
                                @if($invoice->order)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Related Order:</strong></div>
                                        <div class="col-6">#{{ $invoice->order->id }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Invoice Items/Summary --}}
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Description</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                @if($invoice->order)
                                                    Services for Order #{{ $invoice->order->id }}
                                                @else
                                                    Professional Services
                                                @endif
                                            </td>
                                            <td class="text-end">${{ number_format($invoice->amount, 2) }}</td>
                                        </tr>
                                        @if($invoice->tax_amount > 0)
                                            <tr>
                                                <td>Tax</td>
                                                <td class="text-end">${{ number_format($invoice->tax_amount, 2) }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot style="background-color: #343a40; color: white;">
                                        <tr>
                                            <th>Total Amount</th>
                                            <th class="text-end">${{ number_format($invoice->total_amount, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Notes Section --}}
                    @if($invoice->notes)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5>Notes:</h5>
                                <div class="alert alert-info">
                                    {{ $invoice->notes }}
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Invoice Summary --}}
                    <div class="row">
                        <div class="col-md-8">
                            {{-- Payment Status Actions --}}
                            @if($invoice->status === 'pending')
                                <div class="alert alert-warning">
                                    <i class="bi bi-clock"></i>
                                    <strong>Payment Pending</strong><br>
                                    This invoice is awaiting payment. Due date: {{ $invoice->due_date->format('M d, Y') }}
                                </div>
                                <button class="btn btn-success action-btn" 
                                        data-url="{{ route('admin.invoices.mark-paid', $invoice) }}" 
                                        data-action="mark-paid">
                                    <i class="bi bi-check-circle"></i> Mark as Paid
                                </button>
                            @elseif($invoice->status === 'paid')
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle"></i>
                                    <strong>Payment Received</strong><br>
                                    This invoice was paid on {{ $invoice->paid_at->format('M d, Y \a\t H:i') }}
                                </div>
                            @elseif($invoice->status === 'overdue')
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    <strong>Payment Overdue</strong><br>
                                    This invoice was due on {{ $invoice->due_date->format('M d, Y') }}
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <div class="invoice-summary">
                                <h5 class="mb-3">Summary</h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>${{ number_format($invoice->amount, 2) }}</span>
                                </div>
                                @if($invoice->tax_amount > 0)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span>${{ number_format($invoice->tax_amount, 2) }}</span>
                                    </div>
                                @endif
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Total:</strong>
                                    <strong>${{ number_format($invoice->total_amount, 2) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $(document).on('click', '.action-btn', function(e) {
            e.preventDefault();
            const url = $(this).data('url');
            const action = $(this).data('action');

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Confirm Action',
                    text: 'Are you sure you want to mark this invoice as paid?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, mark as paid'
                }).then((result) => {
                    if (result.isConfirmed) {
                        executeAction();
                    }
                });
            } else {
                if (confirm('Are you sure you want to mark this invoice as paid?')) {
                    executeAction();
                }
            }

            function executeAction() {
                $.post(url, {
                    _token: '{{ csrf_token() }}'
                }).done(function(response) {
                    if (response.success) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message);
                        }
                        location.reload();
                    } else {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(response.message);
                        }
                    }
                }).fail(function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Action failed. Please try again.');
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection