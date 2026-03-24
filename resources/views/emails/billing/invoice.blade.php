{{-- resources/views/emails/billing/invoice.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $invoice->order->user->name }},</p>
    <p>A new invoice has been generated for your recent order.</p>

    <table>
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Order Number</th>
                <th>Issue Date</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->order->order_number }}</td>
                <td>{{ $invoice->created_at->format('d M Y') }}</td>
                <td style="{{ $invoice->due_date && $invoice->due_date->lt(now()->addDays(7)) ? 'color: #9b2c2c; font-weight: bold;' : '' }}">
                    {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}
                </td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 20px;"><strong>Order Summary:</strong></p>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->order->orderItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>LKR {{ number_format($item->unit_price, 2) }}</td>
                    <td>LKR {{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">Subtotal</td>
                <td>LKR {{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">Tax (0%)</td>
                <td>LKR 0.00</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold; font-size: 18px; color: #1e3a5f;">Total Due</td>
                <td style="font-weight: bold; font-size: 18px; color: #1e3a5f;">LKR {{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px; padding: 20px; background-color: #f8fafc; border-radius: 8px;">
        <h3 style="margin-top: 0; font-size: 16px; color: #2d3748;">Payment Methods</h3>
        <ul style="padding-left: 20px; font-size: 14px; color: #4a5568;">
            <li>Cash on delivery (at the time of delivery)</li>
            <li>Bank Transfer (mention Invoice Number)</li>
            <li>Online Payment Portal</li>
        </ul>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/portal/billing/{{ $invoice->id }}" class="btn">Pay Online Now</a>
    </div>

    <p>Please ensure payment is made by the due date to avoid service interruption.</p>
    <p>The ISDN Billing Team</p>
@endsection
