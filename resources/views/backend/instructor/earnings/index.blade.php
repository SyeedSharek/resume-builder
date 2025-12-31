@extends('backend.instructor.layouts.app')

@section('title', 'Earnings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-cash-coin text-primary me-2"></i>Earnings
                    </h1>
                    <p class="text-muted mb-0">Track your course sales and revenue</p>
                </div>
                <a href="{{ route('instructor.payouts.index') }}" class="btn btn-success">
                    <i class="bi bi-credit-card me-1"></i>Request Payout
                </a>
            </div>
        </div>
    </div>

    <!-- Earnings Summary -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Earnings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($totalEarnings, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">This Month</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($monthlyEarnings, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-month fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($pendingEarnings, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock-fill fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Available</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($availableBalance, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-wallet2 fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-table me-1"></i>Earnings History
            </h6>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" id="courseFilter">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
                <input type="date" class="form-control form-control-sm" id="dateFrom" placeholder="From">
                <input type="date" class="form-control form-control-sm" id="dateTo" placeholder="To">
                <button class="btn btn-sm btn-primary" onclick="filterEarnings()">Filter</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="earningsTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Course</th>
                            <th>Gross Amount</th>
                            <th>Commission (20%)</th>
                            <th>Net Earnings</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Earnings Info -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="bi bi-info-circle me-1"></i>Earnings Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="bi bi-lightbulb me-1"></i>How Earnings Work</h6>
                        <ul class="mb-0 small">
                            <li>You earn 80% of each course sale</li>
                            <li>Platform takes 20% commission</li>
                            <li>Earnings are available for payout after 7 days</li>
                            <li>Minimum payout amount is $50</li>
                            <li>Payouts are processed weekly</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="bi bi-graph-up me-1"></i>Performance Tips
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <h6><i class="bi bi-trophy me-1"></i>Boost Your Earnings</h6>
                        <ul class="mb-0 small">
                            <li>Create high-quality course content</li>
                            <li>Engage with students in discussions</li>
                            <li>Update courses regularly</li>
                            <li>Promote courses on social media</li>
                            <li>Maintain high course ratings</li>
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
    window.earningsTable = $('#earningsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("instructor.earnings.data") }}',
            type: 'GET',
            data: function(d) {
                d.course = $('#courseFilter').val();
                d.date_from = $('#dateFrom').val();
                d.date_to = $('#dateTo').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'customer_name', name: 'user.name' },
            { data: 'course_title', name: 'course_title', orderable: false },
            { data: 'gross_amount', name: 'total_amount' },
            { data: 'commission', name: 'commission', orderable: false },
            { data: 'net_earnings', name: 'net_earnings', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'status', name: 'status', orderable: false }
        ],
        order: [[6, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "No earnings data found",
            zeroRecords: "No matching earnings found"
        }
    });
});

function filterEarnings() {
    window.earningsTable.ajax.reload();
}

// Clear filters
function clearFilters() {
    $('#courseFilter').val('');
    $('#dateFrom').val('');
    $('#dateTo').val('');
    window.earningsTable.ajax.reload();
}
</script>
@endpush