@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Order {{ $order->order_number }}</h1>
            <div class="text-muted">Status: {{ $order->status }}</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header fw-semibold">Order Items</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Unit</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Line</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-semibold">Total</td>
                                <td class="text-end fw-semibold">{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header fw-semibold">Customer & RDC</div>
                <div class="card-body">
                    <div><span class="text-muted">Customer:</span> {{ $order->user->name }}</div>
                    <div><span class="text-muted">Email:</span> {{ $order->user->email }}</div>
                    <hr>
                    <div><span class="text-muted">RDC:</span> {{ $order->rdcCenter?->code ?? '-' }}</div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header fw-semibold">Delivery</div>
                <div class="card-body">
                    @if($order->delivery)
                        <div><span class="text-muted">Tracking:</span> {{ $order->delivery->tracking_code ?? '-' }}</div>
                        <div><span class="text-muted">Status:</span> {{ $order->delivery->status }}</div>
                        <div><span class="text-muted">Scheduled:</span> {{ optional($order->delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</div>
                        <div><span class="text-muted">Driver:</span> {{ $order->delivery->driver?->name ?? '-' }}</div>
                    @else
                        <div class="text-muted">No delivery record yet.</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header fw-semibold">Payment / Invoice</div>
                <div class="card-body">
                    @if($order->payment)
                        <div><span class="text-muted">Status:</span> {{ $order->payment->status }}</div>
                        <div><span class="text-muted">Method:</span> {{ $order->payment->method }}</div>
                        <div><span class="text-muted">Amount:</span> {{ number_format($order->payment->amount, 2) }}</div>
                        <div class="text-muted small mt-2">Online payment integration placeholder.</div>
                    @else
                        <div class="text-muted">No payment record yet.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

