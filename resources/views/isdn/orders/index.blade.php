@extends('layouts.isdn')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Administrative: Sales Orders</h2>
        <p class="text-muted small mb-0">Monitor and fulfill all system-wide sales transactions</p>
    </div>
    @if(auth()->user()?->primaryRole?->slug === 'customer')
        <a class="btn btn-primary rounded-pill px-4 shadow-sm" href="{{ route('orders.create') }}">
            <i class="fa-solid fa-plus me-2"></i> Place New Order
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
            <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="input-group me-3" style="width: 300px;">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0 rounded-end-pill shadow-none" placeholder="Search orders...">
                    </div>
                </div>
                <div class="btn-group rounded-pill border overflow-hidden p-1 shadow-sm">
                    <button class="btn btn-light btn-sm border-0 fw-bold px-3 active">All</button>
                    <button class="btn btn-light btn-sm border-0 fw-bold px-3">Pending</button>
                    <button class="btn btn-light btn-sm border-0 fw-bold px-3">Shipped</button>
                    <button class="btn btn-light btn-sm border-0 fw-bold px-3">Delivered</button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4 py-3">REF. ORDER</th>
                                <th>CUSTOMER</th>
                                <th>CENTER</th>
                                <th>STATUS</th>
                                <th>DATE</th>
                                <th class="text-end">AMOUNT</th>
                                <th class="text-end pe-4">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark mb-0">{{ $order->order_number }}</div>
                                        <div class="text-muted small">ID: {{ $order->id }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $order->user->name }}</div>
                                        <div class="text-muted small">{{ $order->user->email }}</div>
                                    </td>
                                    <td class="small fw-semibold text-secondary">
                                        <i class="fa-solid fa-warehouse me-2"></i>{{ $order->rdcCenter?->code ?? 'N/A' }}
                                    </td>
                                    <td>
                                        <span class="badge border border-2 px-3 py-2 rounded-pill 
                                            @if($order->status == 'Delivered') border-success bg-success bg-opacity-10 text-success 
                                            @elseif($order->status == 'Cancelled') border-danger bg-danger bg-opacity-10 text-danger
                                            @else border-primary bg-primary bg-opacity-10 text-primary @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="text-end fw-bold text-dark">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-white border px-3">
                                                <i class="fa-solid fa-eye text-primary me-2"></i> View
                                            </a>
                                            <button class="btn btn-sm btn-white border px-2"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fa-solid fa-box-open fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                            <h5 class="fw-bold">No Records Found</h5>
                                            <p class="text-muted">The order database is currently empty for the selected filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
