@extends('backend.admin.layouts.app')

@section('title', 'Revenue Details')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between">
                <h4 class="mb-3 mb-sm-0">Revenue Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.revenue.index') }}">Revenue</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">Revenue Record #{{ $revenue->id }}</h4>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group flex-wrap">
                                <a href="{{ route('admin.revenue.edit', $revenue) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <a href="{{ route('admin.revenue.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Revenue ID:</th>
                                        <td>{{ $revenue->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>User:</th>
                                        <td>{{ $revenue->user ? $revenue->user->name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Source Type:</th>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $revenue->source_type)) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Source ID:</th>
                                        <td>{{ $revenue->source_id ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Amount:</th>
                                        <td><strong class="text-primary">{{ $revenue->formatted_amount }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Commission Rate:</th>
                                        <td>{{ $revenue->commission_rate }}%</td>
                                    </tr>
                                    <tr>
                                        <th>Commission Amount:</th>
                                        <td>{{ number_format($revenue->commission_amount, 2) }} {{ strtoupper($revenue->currency) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Net Amount:</th>
                                        <td><strong class="text-success">{{ $revenue->formatted_net_amount }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Status:</th>
                                        <td>
                                            @php
                                                $badges = [
                                                    'pending' => 'warning',
                                                    'completed' => 'success',
                                                    'failed' => 'danger',
                                                    'refunded' => 'secondary'
                                                ];
                                                $class = $badges[$revenue->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $class }}">{{ ucfirst($revenue->status) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Method:</th>
                                        <td>{{ $revenue->payment_method ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Transaction ID:</th>
                                        <td>{{ $revenue->transaction_id ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Revenue Date:</th>
                                        <td>{{ $revenue->revenue_date->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At:</th>
                                        <td>{{ $revenue->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Updated At:</th>
                                        <td>{{ $revenue->updated_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    @if($revenue->description)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Description</h5>
                            <div class="bg-light p-3 rounded">
                                {{ $revenue->description }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($revenue->metadata)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Metadata</h5>
                            <div class="bg-light p-3 rounded">
                                <pre>{{ json_encode($revenue->metadata, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection