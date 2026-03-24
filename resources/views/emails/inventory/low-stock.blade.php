{{-- resources/views/emails/inventory/low-stock.blade.php --}}
@extends('emails.layouts.base')

@section('content')
    <div style="background-color: #fff5f5; padding: 25px; border-radius: 8px; border: 1px solid #fed7d7; text-align: center; margin-bottom: 30px;">
        <h2 style="color: #9b2c2c; margin-top: 0; font-size: 22px;">⚠ Low Stock Alert</h2>
        <p style="color: #9b2c2c; margin-bottom: 0;">This is an automated stock alert for {{ $inventory->rdcCenter->name }}</p>
    </div>

    <table style="background-color: #f8fafc; border-radius: 8px;">
        <thead>
            <tr>
                <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">Product</th>
                <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">SKU</th>
                <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">Current Qty</th>
                <th style="padding: 12px; border-bottom: 2px solid #fed7d7;">Reorder Level</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; text-align: center; border-bottom: none;">{{ $product->name }}</td>
                <td style="padding: 12px; text-align: center; border-bottom: none;">{{ $product->sku ?? 'N/A' }}</td>
                <td style="padding: 12px; text-align: center; font-weight: bold; color: #9b2c2c; border-bottom: none;">{{ $currentQty }}</td>
                <td style="padding: 12px; text-align: center; border-bottom: none;">{{ $inventory->reorder_level }} units</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px; padding: 20px; background-color: #fffaf0; border-radius: 8px; border: 1px solid #feebc8; border-top: 5px solid #dd6b20;">
        <p style="color: #9c4221; margin: 0; font-weight: bold;">Immediate action required. Stock is below the reorder threshold.</p>
        <ul style="color: #9c4221; margin: 10px 0 0 0; padding-left: 20px; font-size: 14px;">
            <li>Current Qty: {{ $currentQty }}</li>
            <li>Reorder Level: {{ $inventory->reorder_level }}</li>
            <li>Reorder Qty: {{ $inventory->reorder_quantity }}</li>
        </ul>
    </div>

    <p style="margin-top: 30px; text-align: center;">Log in to the ISDN portal to initiate a stock transfer or procurement request.</p>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/portal/inventory/{{ $inventory->id }}" class="btn">View Inventory Details</a>
    </div>

    <p style="margin-top: 30px; font-size: 12px; color: #718096;">Sent to: RDC Manager + HQ Managers</p>
@endsection
