<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'talent-Hub Invoice - AI Resume Builder, Job Marketplace & LMS')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }

        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .company-tagline {
            color: #666;
            font-size: 14px;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin: 30px 0 10px 0;
        }

        .invoice-number {
            color: #666;
            font-size: 16px;
        }

        .invoice-details {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }

        .invoice-details .left,
        .invoice-details .right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .invoice-details .right {
            text-align: right;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .invoice-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .invoice-table .amount {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .payment-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Resume Builder Pro</div>
        <div class="company-tagline">Professional Resume & Career Services</div>

        <div class="invoice-title">INVOICE</div>
        <div class="invoice-number">#{{ $invoice->order_number }}</div>
    </div>

    <div class="invoice-details">
        <div class="left">
            <div class="section-title">Bill To:</div>
            <div>{{ $invoice->billing_address['billing_name'] ?? $invoice->user->name }}</div>
            <div>{{ $invoice->billing_address['billing_email'] ?? $invoice->user->email }}</div>
            @if(isset($invoice->billing_address['billing_phone']))
            <div>{{ $invoice->billing_address['billing_phone'] }}</div>
            @endif
            @if(isset($invoice->billing_address['billing_address']))
            <div>{{ $invoice->billing_address['billing_address'] }}</div>
            <div>
                {{ $invoice->billing_address['billing_city'] ?? '' }}
                {{ $invoice->billing_address['billing_state'] ?? '' }}
                {{ $invoice->billing_address['billing_zip'] ?? '' }}
            </div>
            <div>{{ $invoice->billing_address['billing_country'] ?? '' }}</div>
            @endif
        </div>

        <div class="right">
            <div class="section-title">Invoice Details:</div>
            <div><strong>Invoice Date:</strong> {{ $invoice->created_at->format('M d, Y') }}</div>
            @if($invoice->paid_at)
            <div><strong>Payment Date:</strong> {{ $invoice->paid_at->format('M d, Y') }}</div>
            @endif
            <div><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}</div>
            <div><strong>Status:</strong>
                <span class="status-badge status-{{ $invoice->status }}">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Period</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $invoice->plan->name ?? 'N/A'  }} Plan</strong><br>
                    <small>{{ $invoice->plan->description ?? 'N/A' }}</small>
                </td>
                <td>{{ $invoice->plan->duration_days ?? 'N/A'}} days</td>
                <td class="amount">${{ number_format($invoice->total - $invoice->tax_amount, 2) }}</td>
            </tr>
            @if($invoice->tax_amount > 0)
            <tr>
                <td>Tax (10%)</td>
                <td>-</td>
                <td class="amount">${{ number_format($invoice->tax_amount, 2) }}</td>
            </tr>
            @endif
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>Total Amount</strong></td>
                <td class="amount"><strong>${{ number_format($invoice->total, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->status === 'completed')
    <div class="payment-info">
        <div class="section-title">Payment Information</div>
        <p><strong>Payment Status:</strong> Completed</p>
        @if($invoice->paid_at)
        <p><strong>Payment Date:</strong> {{ $invoice->paid_at->format('F d, Y \a\t h:i A') }}</p>
        @endif
        <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $invoice->payment_method)) }}</p>
        @if($invoice->payment_id)
        <p><strong>Transaction ID:</strong> {{ $invoice->payment_id }}</p>
        @endif
    </div>
    @endif

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>
            Resume Builder Pro | support@resumebuilder.com | +8801340424625<br>
            This is a computer-generated invoice. No signature required.
        </p>
        <p><small>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</small></p>
    </div>
</body>
</html>
