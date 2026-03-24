{{-- resources/views/emails/deliveries/dispatched.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $order->user->name }},</p>
    <div style="background-color: #f0fff4; padding: 25px; border-radius: 8px; border: 1px solid #c6f6d5; text-align: center; margin-bottom: 30px;">
        <h2 style="color: #276749; margin-top: 0; font-size: 22px;">Great news! Your order is out for delivery.</h2>
        <p style="color: #276749; margin-bottom: 0;">Order #{{ $order->order_number }}</p>
    </div>

    <table style="background-color: #f8fafc; border-radius: 8px;">
        <tr>
            <th style="padding: 15px; border: none; width: 140px;">Driver Name</th>
            <td style="padding: 15px; border: none;">{{ $delivery->deliveryRoute->driver->name ?? 'ISDN Driver' }}</td>
        </tr>
        <tr>
            <th style="padding: 15px; border: none;">Est. Arrival</th>
            <td style="padding: 15px; border: none;">Within 24–48 hours</td>
        </tr>
        <tr>
            <th style="padding: 15px; border: none;">Delivery Address</th>
            <td style="padding: 15px; border: none;">{{ $order->delivery_address }}</td>
        </tr>
    </table>

    <p style="margin-top: 30px; text-align: center;">
        If you are unavailable, our driver will attempt redelivery or contact you directly.
    </p>

    <div style="text-align: center; margin-top: 40px;">
        <a href="{{ config('app.url') }}/portal/track/{{ $order->id }}" class="btn">Track in Real Time</a>
    </div>

    <p style="margin-top: 30px;">Thank you for your patience.</p>
    <p>The ISDN Logistics Team</p>
@endsection
