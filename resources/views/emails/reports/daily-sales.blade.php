{{-- resources/views/emails/reports/daily-sales.blade.php --}}
@extends('emails.layout')

@section('content')
<h1 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 24px; text-transform: uppercase; letter-spacing: -0.025em;">
    Daily Sales Summary for {{ $date->format('d M Y') }}
</h1>

<p style="color: #64748b; margin-bottom: 32px;">
    The automated reporting system has generated the following performance snapshot for all Regional Distribution Centres.
</p>

<!-- KPI Table -->
<h2 style="color: #0f172a; font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 16px;">Key Performance Indicators</h2>
<div style="background: #f8fafc; border-radius: 12px; padding: 24px; border: 1px solid #e2e8f0; margin-bottom: 32px;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="padding-bottom: 8px; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Total Revenue</td>
            <td style="padding-bottom: 8px; text-align: right; color: #0284c7; font-weight: 900; font-size: 18px;">LKR {{ number_format($summary['total_revenue'], 2) }}</td>
        </tr>
        <tr>
            <td style="padding-vertical: 8px; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Total Orders</td>
            <td style="padding-vertical: 8px; text-align: right; color: #0f172a; font-weight: 900;">{{ number_format($summary['total_orders']) }}</td>
        </tr>
        <tr>
            <td style="padding-top: 8px; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase;">Avg Order Value</td>
            <td style="padding-top: 8px; text-align: right; color: #0f172a; font-weight: 900;">LKR {{ number_format($summary['average_order_value'], 2) }}</td>
        </tr>
    </table>
</div>

<!-- Top Products -->
<h2 style="color: #0f172a; font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 16px;">Top 5 Products by Revenue</h2>
<table width="100%" cellpadding="12" cellspacing="0" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: 32px; border-collapse: separate;">
    <thead>
        <tr style="background: #f1f5f9;">
            <th align="left" style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase; padding: 12px;">Product</th>
            <th align="right" style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase; padding: 12px;">Revenue (LKR)</th>
        </tr>
    </thead>
    <tbody>
        @foreach(collect($summary['top_products'])->take(5) as $item)
        <tr>
            <td style="padding: 12px; border-top: 1px solid #f1f5f9; font-weight: 700; color: #334155;">{{ $item->product->name }}</td>
            <td align="right" style="padding: 12px; border-top: 1px solid #f1f5f9; font-weight: 900; color: #0f172a;">{{ number_format($item->revenue, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- RDC Breakdown -->
<h2 style="color: #0f172a; font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 16px;">Regional Revenue Breakdown</h2>
<table width="100%" cellpadding="12" cellspacing="0" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; border-collapse: separate;">
    <thead>
        <tr style="background: #f1f5f9;">
            <th align="left" style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase; padding: 12px;">RDC Center</th>
            <th align="right" style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase; padding: 12px;">Revenue (LKR)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($summary['revenue_by_rdc'] as $rdc)
        <tr>
            <td style="padding: 12px; border-top: 1px solid #f1f5f9; font-weight: 700; color: #334155;">{{ $rdc->rdcCenter->name }}</td>
            <td align="right" style="padding: 12px; border-top: 1px solid #f1f5f9; font-weight: 900; color: #0f172a;">{{ number_format($rdc->revenue, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top: 40px; text-align: center; background: #fffbeb; border: 1px solid #fef3c7; padding: 20px; border-radius: 12px;">
    <p style="margin: 0; color: #92400e; font-size: 13px; font-weight: 700;">Full detailed report insights are available in the ISDN Management Portal.</p>
</div>
@endsection
