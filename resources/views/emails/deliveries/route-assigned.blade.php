{{-- resources/views/emails/deliveries/route-assigned.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <div style="background-color: #ebf8ff; padding: 25px; border-radius: 8px; border: 1px solid #bee3f8; text-align: center; margin-bottom: 30px; border-top: 5px solid #2b6cb0;">
        <h2 style="color: #2b6cb0; margin-top: 0; font-size: 22px;">New Delivery Route Assigned</h2>
        <p style="color: #2b6cb0; margin-bottom: 0;">Date: {{ $route->scheduled_date ? $route->scheduled_date->format('d M Y') : now()->format('d M Y') }}</p>
    </div>

    <p>Dear {{ $route->driver->name }},</p>
    <p>You have been assigned a delivery route with {{ $route->deliveries->count() }} stops.</p>

    <div style="margin-top: 20px; padding: 20px; background-color: #f8fafc; border-radius: 8px; border: 1px solid #edf2f7;">
        <p style="margin-top: 0; font-weight: bold; color: #2d3748;">Route details:</p>
        <ul style="padding-left: 20px; font-size: 14px; color: #4a5568;">
            <li>Vehicle: <strong style="color: #2b6cb0;">{{ $route->vehicle->plate_number ?? 'Assigned Vehicle' }}</strong></li>
            <li>RDC Center: {{ $route->rdcCenter->name }}</li>
            <li>Total Stops: {{ $route->deliveries->count() }}</li>
        </ul>
    </div>

    <p style="margin-top: 30px; font-weight: bold; color: #2d3748;">Delivery Stops:</p>
    <table>
        <thead>
            <tr>
                <th>Stop #</th>
                <th>Customer Name</th>
                <th>Delivery Address</th>
                <th>Order Number</th>
            </tr>
        </thead>
        <tbody>
            @foreach($route->deliveries as $index => $delivery)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $delivery->order->user->name ?? 'N/A' }}</td>
                    <td>{{ $delivery->order->delivery_address ?? 'N/A' }}</td>
                    <td>{{ $delivery->order->order_number ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; padding: 20px; background-color: #fffaf0; border-radius: 8px; border: 1px solid #feebc8; border-left: 5px solid #dd6b20;">
        <p style="color: #9c4221; margin: 0; font-weight: bold;">Reporting Requirement:</p>
        <p style="color: #9c4221; margin: 5px 0 0 0; font-size: 14px;">Please report to {{ $route->rdcCenter->name }} by <strong>7:00 AM</strong> on the scheduled date for vehicle pickup and security check.</p>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="{{ config('app.url') }}/driver-portal/route/{{ $route->id }}" class="btn">View Route Details</a>
    </div>

    <p style="margin-top: 30px; text-align: center;">Log in to the ISDN Driver App for GPS navigation and real-time updates.</p>
    <p>The ISDN Fleet Management Team</p>
@endsection
