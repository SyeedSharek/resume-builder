<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }
        
        .company-info h1 {
            color: #3b82f6;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .company-info p {
            color: #666;
            margin: 2px 0;
        }
        
        .invoice-details {
            text-align: right;
        }
        
        .invoice-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .invoice-date {
            color: #666;
            margin-bottom: 5px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .billing-section {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
        }
        
        .billing-info h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .billing-info p {
            margin: 5px 0;
            color: #666;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .items-table th,
        .items-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .items-table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #d1d5db;
        }
        
        .items-table tr:hover {
            background: #f9fafb;
        }
        
        .item-name {
            font-weight: 600;
            color: #333;
        }
        
        .item-description {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .totals-section {
            margin-top: 30px;
            border-top: 2px solid #e5e7eb;
            padding-top: 20px;
        }
        
        .totals-table {
            width: 100%;
            max-width: 300px;
            margin-left: auto;
        }
        
        .totals-table td {
            padding: 8px 0;
            border: none;
        }
        
        .totals-table .total-row {
            border-top: 2px solid #3b82f6;
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }
        
        .totals-table .total-row td {
            padding-top: 15px;
        }
        
        .payment-info {
            margin-top: 40px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
        }
        
        .payment-info h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .payment-details {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        @media print {
            .invoice-container {
                padding: 20px;
            }
            
            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <h1>TalentHub</h1>
                <p>AI-Powered Career Development Platform</p>
                <p>Email: support@talenthub.com</p>
                <p>Phone: +1 (555) 123-4567</p>
            </div>
            <div class="invoice-details">
                <div class="invoice-number">Invoice #{{ $order->order_number }}</div>
                <div class="invoice-date">Date: {{ $order->created_at->format('M d, Y') }}</div>
                <div class="invoice-date">Due Date: {{ $order->created_at->format('M d, Y') }}</div>
                <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <!-- Billing Information -->
        <div class="billing-section">
            <div class="billing-info">
                <h3>Bill To:</h3>
                <p><strong>{{ $order->user->name }}</strong></p>
                <p>{{ $order->user->email }}</p>
                @if($order->user->phone)
                    <p>{{ $order->user->phone }}</p>
                @endif
            </div>
            <div class="billing-info">
                <h3>Payment Information:</h3>
                @if($order->payment)
                    <p><strong>Method:</strong> {{ ucfirst($order->payment->payment_method) }}</p>
                    <p><strong>Transaction ID:</strong> {{ $order->payment->transaction_id }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($order->payment->status) }}</p>
                @else
                    <p>Payment information not available</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Type</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <div class="item-name">
                            @if($item->course)
                                {{ $item->course->title }}
                                <div class="item-description">
                                    Course by {{ $item->course->instructor->name ?? 'Unknown Instructor' }}
                                </div>
                            @elseif($item->subscription)
                                {{ $item->subscription->name }}
                                <div class="item-description">
                                    Subscription Plan
                                </div>
                            @else
                                {{ $item->name ?? 'Unknown Item' }}
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($item->course)
                            Course
                        @elseif($item->subscription)
                            Subscription
                        @else
                            Item
                        @endif
                    </td>
                    <td class="text-right">{{ $item->quantity ?? 1 }}</td>
                    <td class="text-right">${{ number_format($item->price, 2) }}</td>
                    <td class="text-right">${{ number_format($item->total ?? $item->price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">${{ number_format($order->total_amount + ($order->discount_amount ?? 0), 2) }}</td>
                </tr>
                @if($order->discount_amount && $order->discount_amount > 0)
                <tr>
                    <td>Discount:</td>
                    <td class="text-right">-${{ number_format($order->discount_amount, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td>Tax:</td>
                    <td class="text-right">${{ number_format($order->tax_amount ?? 0, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total:</td>
                    <td class="text-right">${{ number_format($order->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Payment Information -->
        @if($order->payment)
        <div class="payment-info">
            <h3>Payment Details</h3>
            <div class="payment-details">
                <span>Payment Method:</span>
                <span>{{ ucfirst($order->payment->payment_method) }}</span>
            </div>
            <div class="payment-details">
                <span>Transaction ID:</span>
                <span>{{ $order->payment->transaction_id }}</span>
            </div>
            <div class="payment-details">
                <span>Payment Date:</span>
                <span>{{ $order->payment->created_at->format('M d, Y g:i A') }}</span>
            </div>
            <div class="payment-details">
                <span>Amount Paid:</span>
                <span><strong>${{ number_format($order->payment->amount, 2) }}</strong></span>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your business!</strong></p>
            <p>This is a computer-generated invoice. No signature required.</p>
            <p>For questions about this invoice, please contact support@talenthub.com</p>
            <p>TalentHub - Empowering Your Career Journey</p>
        </div>
    </div>
</body>
</html>