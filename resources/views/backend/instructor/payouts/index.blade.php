@extends('backend.instructor.layouts.app')

@section('title', 'Payouts')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-credit-card text-primary me-2"></i>Payouts
                    </h1>
                    <p class="text-muted mb-0">Request and track your earnings payouts</p>
                </div>
                @if($availableBalance >= 50)
                    <a href="{{ route('instructor.payouts.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Request Payout
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Payout Summary -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Available Balance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($availableBalance, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-wallet2 fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Payouts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($totalPayouts, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Payouts</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($pendingPayouts, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock-fill fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payout Requirements -->
    @if($availableBalance < 50)
        <div class="alert alert-warning mb-4">
            <h6><i class="bi bi-exclamation-triangle me-1"></i>Minimum Payout Amount</h6>
            <p class="mb-0">You need at least $50.00 in available balance to request a payout. Current balance: ${{ number_format($availableBalance, 2) }}</p>
        </div>
    @endif

    <!-- Payouts Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-table me-1"></i>Payout History
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="payoutsTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Requested</th>
                            <th>Processed</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Payout Information -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-info-circle me-1"></i>Payout Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="bi bi-lightbulb me-1"></i>How Payouts Work</h6>
                        <ul class="mb-0 small">
                            <li>Minimum payout amount is $50.00</li>
                            <li>Payouts are processed within 3-5 business days</li>
                            <li>You can request payouts weekly</li>
                            <li>Payment methods: PayPal, Bank Transfer</li>
                            <li>Processing fees may apply</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="bi bi-shield-check me-1"></i>Security & Support
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <h6><i class="bi bi-lock me-1"></i>Secure Payments</h6>
                        <ul class="mb-0 small">
                            <li>All transactions are encrypted</li>
                            <li>Payment details are securely stored</li>
                            <li>24/7 support for payout issues</li>
                            <li>Automatic fraud detection</li>
                            <li>Transaction history tracking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#payoutsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("instructor.payouts.data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'amount_formatted', name: 'amount' },
            { data: 'payment_method', name: 'payment_method' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'requested_date', name: 'requested_at' },
            { data: 'processed_date', name: 'processed_at' }
        ],
        order: [[4, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No payout requests found",
            zeroRecords: "No matching payout requests found"
        }
    });
});
</script>
@endpush