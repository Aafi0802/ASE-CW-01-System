{{-- resources/views/emails/billing/receipt.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <p>Dear {{ $invoice->order->user->name }},</p>
    <p>Thank you for your payment. We have successfully processed your transaction.</p>

    <table>
        <thead>
            <tr>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Amount Paid</th>
                <th>Transaction Ref</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                <td>{{ strtoupper($payment->method ?? 'N/A') }}</td>
                <td>LKR {{ number_format($payment->amount, 2) }}</td>
                <td>#{{ $payment->transaction_id ?? $payment->id }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin: 30px 0; text-align: center;">
        @if($invoice->status === 'paid')
            <div style="padding: 15px; background-color: #f0fff4; border-radius: 8px; border: 1px solid #c6f6d5; display: inline-block;">
                <span style="color: #276749; font-weight: bold; font-size: 18px;">PAID IN FULL</span>
            </div>
        @else
            <div style="padding: 15px; background-color: #fffaf0; border-radius: 8px; border: 1px solid #feebc8; display: inline-block;">
                <span style="color: #9c4221; font-weight: bold; font-size: 18px;">PARTIAL PAYMENT</span>
                <p style="margin: 5px 0 0 0; font-size: 14px; color: #7b341e;">Outstanding balance: LKR {{ number_format($invoice->total_amount - $invoice->amount_paid, 2) }}</p>
            </div>
        @endif
    </div>

    <p style="text-align: center;">Thank you for your business. We appreciate your prompt payment.</p>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/portal/billing/{{ $invoice->id }}" class="btn">View Invoice History</a>
    </div>

    <p>The ISDN Billing Team</p>
@endsection
