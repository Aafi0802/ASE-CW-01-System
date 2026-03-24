{{-- resources/views/emails/orders/status-update.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $order->user->name }},</p>
    <p>Your order <strong>{{ $order->order_number }}</strong> has been updated.</p>

    <div style="margin: 20px 0; text-align: center;">
        <span class="badge badge-{{ $order->status }}">
            {{ strtoupper($order->status) }}
        </span>
    </div>

    <p style="background-color: #f8fafc; padding: 20px; border-left: 4px solid #1e3a5f; border-radius: 4px;">
        {{ $statusMessage }}
    </p>

    <table>
        <tr>
            <th style="width: 150px;">Order Number</th>
            <td>{{ $order->order_number }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $order->created_at->format('d M Y') }}</td>
        </tr>
        <tr>
            <th>Total Amount</th>
            <td>LKR {{ number_format($order->total_amount, 2) }}</td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/portal/orders/{{ $order->id }}" class="btn">View Order Details</a>
    </div>

    <p>Thank you for choosing ISDN.</p>
@endsection
