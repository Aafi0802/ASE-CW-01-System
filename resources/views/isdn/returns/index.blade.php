@extends('layouts.isdn')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Returns & Damaged Goods</h2>
        <p class="text-muted small mb-0">Auditing provincial distribution returns and inventory re-adjustments</p>
    </div>
</div>

<div class="row g-4">
    @foreach($requests as $req)
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center text-md-start">
                             <div class="fw-bold text-muted small mb-1">REQ-LOG #{{ $req->id }}</div>
                             <span class="badge rounded-pill border border-2 px-3 py-1 
                                @if($req->status == 'Approved') border-success text-success bg-success bg-opacity-10
                                @elseif($req->status == 'Rejected') border-danger text-danger bg-danger bg-opacity-10
                                @else border-warning text-warning bg-warning bg-opacity-10 @endif">
                                {{ $req->status }}
                             </span>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-bold text-dark h6 mb-1">{{ $req->product->name }}</div>
                            <div class="text-muted small">Qty to Return: <strong>{{ $req->quantity }} Units</strong></div>
                            <div class="text-muted small">Source: <a href="{{ route('orders.show', $req->order) }}" class="text-primary text-decoration-none">Order #{{ $req->order->order_number }}</a></div>
                        </div>
                        <div class="col-md-3">
                            <div class="badge bg-light text-dark mb-1">{{ $req->reason }}</div>
                            <p class="text-muted small italic mb-0">"{{ $req->description }}"</p>
                        </div>
                        <div class="col-md-3 text-md-end pt-3 pt-md-0">
                            @if($req->status == 'Pending')
                                <form action="{{ route('returns.update_status', $req) }}" method="POST" class="d-flex gap-2 justify-content-md-end">
                                    @csrf @method('PUT')
                                    <button name="status" value="Approved" class="btn btn-success btn-sm rounded-pill px-3 shadow-none">Accept & Restock</button>
                                    <button name="status" value="Rejected" class="btn btn-danger btn-sm rounded-pill px-3 shadow-none">Reject</button>
                                </form>
                            @else
                                <div class="text-muted small fw-bold"><i class="fa-solid fa-clock-rotate-left me-1"></i> Recorded on {{ $req->updated_at->format('M d, H:i') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <div class="col-12 mt-3">{{ $requests->links() }}</div>
</div>
@endsection
