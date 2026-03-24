@extends('layouts.isdn')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h4 mb-0">Invoice for Order {{ $order->order_number }}</h1>
            <div class="text-muted">Customer: {{ $order->user->name }} ({{ $order->user->email }})</div>
        </div>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">Back to order</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h2 class="h6">Bill To</h2>
                    <p class="mb-1">{{ $order->user->name }}</p>
                    <p class="mb-1">{{ $order->user->email }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h2 class="h6">Invoice Details</h2>
                    <p class="mb-1"><strong>Order #:</strong> {{ $order->order_number }}</p>
                    <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
                    <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
                    <p class="mb-1"><strong>RDC:</strong> {{ $order->rdcCenter?->code ?? '-' }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-end">Unit price</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Line total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td class="text-end">Rs. {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">Rs. {{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-semibold">Total</td>
                        <td class="text-end fw-semibold">Rs. {{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                    @if($order->payment)
                        <tr>
                            <td colspan="3" class="text-end">Payment status</td>
                            <td class="text-end">{{ $order->payment->status }} ({{ $order->payment->method }})</td>
                        </tr>
                    @endif
                    </tfoot>
                </table>
            </div>

            @if($order->payment && $order->payment->status !== 'Paid' && auth()->user()?->primaryRole?->slug === 'customer' && auth()->id() === $order->user_id)
                <form method="POST" action="{{ route('orders.pay.stripe', $order) }}" class="mt-3">
                    @csrf
                    <button class="btn btn-success">Pay with Stripe</button>
                </form>
            @endif

            <div class="mt-3 text-muted small">
                Stripe Checkout integration enabled (test mode supported). Payment status updates after Stripe webhook confirmation.
            </div>
        </div>
    </div>
@endsection

