@extends('layouts.storefront')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Order History</h2>
        <p class="text-muted small mb-0">Review and track all your previous and current orders</p>
    </div>
    <a href="{{ route('storefront.index') }}" class="btn btn-theme rounded-pill px-4">
        <i class="fa-solid fa-plus me-2"></i> New Purchase
    </a>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4 py-3">ORDER #</th>
                                <th>FULFILLMENT CENTER</th>
                                <th>STATUS</th>
                                <th>ITEMS</th>
                                <th class="text-end">TOTAL</th>
                                <th class="text-end pe-4">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark mb-0">{{ $order->order_number }}</div>
                                        <div class="text-muted small">{{ $order->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="small">
                                        <i class="fa-solid fa-warehouse text-muted me-2"></i>{{ $order->rdcCenter->name }}
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill border border-2 px-3 py-2 
                                            @if($order->status == 'Delivered') border-success bg-success bg-opacity-10 text-success @else border-primary bg-primary bg-opacity-10 text-primary @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $order->orderItems->count() }} items
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">
                                            Track & Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fa-solid fa-receipt fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                            <h5 class="fw-bold">No orders found</h5>
                                            <p class="text-muted">You haven't placed any orders yet. Start your first purchase today!</p>
                                            <a href="{{ route('storefront.index') }}" class="btn btn-primary rounded-pill px-5 mt-2">Go Shopping</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
