{{-- resources/views/pdf/invoice.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; line-height: 1.4; color: #333; margin: 0; padding: 0.5cm; }
        .header { margin-bottom: 20px; overflow: hidden; padding-bottom: 20px; border-bottom: 2px solid #1e3a5f; }
        .company-info { float: left; width: 60%; }
        .company-name { font-size: 20pt; font-weight: bold; color: #1e3a5f; margin: 0; }
        .invoice-title { float: right; width: 35%; text-align: right; }
        .invoice-title h1 { margin: 0; font-size: 24pt; color: #1e3a5f; }
        .details { margin-bottom: 40px; }
        .bill-to { float: left; width: 50%; }
        .invoice-details { float: right; width: 45%; border: 1px solid #edf2f7; background-color: #f7fafc; padding: 15px; border-radius: 8px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .table th { background-color: #1e3a5f; color: #ffffff; padding: 10px; text-align: left; }
        .table td { padding: 10px; border-bottom: 1px solid #edf2f7; }
        .totals { float: right; width: 35%; margin-top: 30px; }
        .totals-row { overflow: hidden; margin-bottom: 5px; border-bottom: 1px solid #edf2f7; padding-bottom: 5px; }
        .totals-label { float: left; width: 60%; font-weight: bold; }
        .totals-value { float: right; width: 35%; text-align: right; }
        .grand-total { border-top: 2px solid #1e3a5f; padding-top: 10px; font-size: 14pt; color: #1e3a5f; }
        .payment-info { margin-top: 50px; padding: 15px; background-color: #ebf8ff; border: 1px solid #bee3f8; border-radius: 8px; }
        .btn-status { display: inline-block; padding: 5px 15px; border-radius: 99px; font-size: 10pt; font-weight: bold; }
        .status-paid { background-color: #c6f6d5; color: #276749; }
        .status-unpaid { background-color: #feebc8; color: #9c4221; }
        .footer { margin-top: 50px; text-align: center; font-size: 9pt; color: #a0aec0; border-top: 1px solid #edf2f7; padding-top: 20px; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h2 class="company-name">ISDN Distribution Network</h2>
            <p>123 Island Wharf Rd, Colombo 03, Sri Lanka</p>
            <p>Phone: +94 11 234 5678 | Email: billing@isdn.lk</p>
        </div>
        <div class="invoice-title">
            <h1>TAX INVOICE</h1>
        </div>
    </div>
    <div class="clear"></div>

    <div class="details">
        <div class="bill-to">
            <h3 style="color: #1e3a5f;">Bill To:</h3>
            <p><strong>{{ $invoice->order->user->name }}</strong></p>
            <p>{{ $invoice->order->delivery_address }}</p>
            <p>Phone: {{ $invoice->order->user->phone ?? 'N/A' }}</p>
            <p>Email: {{ $invoice->order->user->email }}</p>
        </div>
        <div class="invoice-details">
            <table style="width: 100%;">
                <tr><td><strong>Invoice #</strong></td><td style="text-align: right;">{{ $invoice->invoice_number }}</td></tr>
                <tr><td><strong>Date issued:</strong></td><td style="text-align: right;">{{ $invoice->created_at->format('d M Y') }}</td></tr>
                <tr><td><strong>Due Date:</strong></td><td style="text-align: right;">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}</td></tr>
                <tr><td><strong>Status:</strong></td><td style="text-align: right;"><span class="btn-status status-{{ $invoice->status }}">{{ strtoupper($invoice->status) }}</span></td></tr>
                <tr><td><strong>Order ID:</strong></td><td style="text-align: right;">#{{ $invoice->order->order_number }}</td></tr>
            </table>
        </div>
    </div>
    <div class="clear"></div>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Qty</th>
                <th style="text-align: right;">Unit Price</th>
                <th style="text-align: right;">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->order->orderItems as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->sku ?? 'N/A' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td style="text-align: right;">LKR {{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right;">LKR {{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span class="totals-label">Subtotal</span>
            <span class="totals-value">LKR {{ number_format($invoice->total_amount, 2) }}</span>
        </div>
        <div class="totals-row">
            <span class="totals-label">Discount</span>
            <span class="totals-value">- LKR 0.00</span>
        </div>
        <div class="totals-row" style="border-bottom: none;">
            <span class="totals-label">Tax (0%)</span>
            <span class="totals-value">LKR 0.00</span>
        </div>
        <div class="totals-row grand-total">
            <span class="totals-label" style="font-size: 14pt;">TOTAL DUE</span>
            <span class="totals-value" style="font-size: 14pt;">LKR {{ number_format($invoice->total_amount, 2) }}</span>
        </div>
    </div>
    <div class="clear"></div>

    <div class="payment-info">
        <h4 style="margin-top: 0; color: #1e3a5f;">Payment Instructions:</h4>
        <p>1. Please pay by the due date. LKR 500 penalty applies for late payments.</p>
        <p>2. For bank transfers, quote the INV# as the reference.</p>
        <p>3. Online payment available at: <strong>https://portal.isdn.lk/pay/{{ $invoice->id }}</strong></p>
    </div>

    <div class="footer">
        <p>This is a computer-generated invoice and doesn't require a physical signature.</p>
        <p>© {{ date('Y') }} ISDN Distribution Network. All rights reserved.</p>
    </div>
</body>
</html>
