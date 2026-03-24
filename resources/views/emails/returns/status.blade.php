{{-- resources/views/emails/returns/status.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $return->customer->name }},</p>
    <p>Your return request for order <strong>#{{ $return->order->order_number }}</strong> has been reviewed.</p>

    <div style="margin: 30px 0; text-align: center;">
        @if($decision === 'approved')
            <div style="padding: 15px; background-color: #f0fff4; border-radius: 8px; border: 1px solid #c6f6d5; display: inline-block;">
                <span class="badge badge-delivered" style="font-size: 18px;">APPROVED</span>
            </div>
            <p style="margin-top: 20px;">Your return has been approved. Eligible items will be processed within 5–7 business days. Please drop off the items at your nearest RDC or await our courier callback.</p>
            
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Condition</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($return->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ ucfirst($item->condition ?? 'N/A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 15px; background-color: #fff5f5; border-radius: 8px; border: 1px solid #fed7d7; display: inline-block;">
                <span class="badge badge-cancelled" style="font-size: 18px;">REJECTED</span>
            </div>
            <p style="margin-top: 20px; font-weight: bold; color: #9b2c2c;">Unfortunately, your return request was not approved.</p>
            <p style="padding: 15px; background-color: #f8fafc; border-radius: 4px; border-left: 4px solid #9b2c2c; font-style: italic;">
                Reason: {{ $return->reviewer_notes ?: 'No specific reason provided.' }}
            </p>
        @endif
    </div>

    <div style="margin-top: 30px; font-size: 14px; color: #718096; border-top: 1px solid #edf2f7; padding-top: 15px;">
        <p><strong>Order Reference:</strong> {{ $return->order->order_number }}<br>
        <strong>Return Request ID:</strong> #{{ $return->id }}</p>
    </div>

    <p style="margin-top: 30px;">Contact us at <a href="mailto:support@isdn.lk">support@isdn.lk</a> if you require further assistance.</p>
    <p>The ISDN Support Team</p>
@endsection
