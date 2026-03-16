@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Orders</h1>
        @if(auth()->user()?->role?->slug === 'customer')
            <a class="btn btn-primary btn-sm" href="{{ route('orders.create') }}">Place order</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>RDC</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->rdcCenter?->code ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                            <td class="text-end">{{ number_format($order->total_amount, 2) }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('orders.show', $order) }}">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
@endsection

