{{-- resources/views/emails/orders/confirmation.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $order->user->name }},</p>
    <p>Thank you for your order. Here are your order details:</p>

    <table>
        <thead>
            <tr>
                <th>Order Number</th>
                <th>Date</th>
                <th>Status</th>
                <th>RDC</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td><span class="badge badge-pending">{{ $order->status }}</span></td>
                <td>{{ $order->rdcCenter->name }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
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
                <td>LKR {{ number_format($order->subtotal, 2) }}</td>
            </tr>
            @if($order->discount_amount > 0)
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">Discount</td>
                <td>- LKR {{ number_format($order->discount_amount, 2) }}</td>
            </tr>
            @endif
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold; font-size: 18px; color: #1e3a5f;">Total</td>
                <td style="font-weight: bold; font-size: 18px; color: #1e3a5f;">LKR {{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <p style="margin-top: 30px;">
        <strong>Estimated delivery:</strong> 24–48 hours<br>
        <strong>Delivery Address:</strong> {{ $order->delivery_address }}
    </p>

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/portal/orders/{{ $order->id }}" class="btn">Track Your Order</a>
    </div>

    <p>Warm regards,<br>The ISDN Team</p>
@endsection
