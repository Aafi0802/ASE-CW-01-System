@extends('layouts.isdn')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Fleet Operations: Deliveries</h2>
        <p class="text-muted small mb-0">Track all current and completed transportations</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
            <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center border-bottom">
                 <h5 class="fw-bold mb-0">Active Deliveries</h5>
                 <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-light border-end-0 rounded-start-pill"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" class="form-control bg-light border-start-0 rounded-end-pill shadow-none" placeholder="Search track ID...">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4 py-3">TRACKING CODE</th>
                                <th>ORDER REF</th>
                                <th>DRIVER AGENT</th>
                                <th>STATUS</th>
                                <th>LAST UPDATE</th>
                                <th class="text-end pe-4">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliveries as $delivery)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark text-monospace">{{ $delivery->tracking_code }}</div>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $delivery->order) }}" class="fw-medium text-primary text-decoration-none">
                                            #{{ $delivery->order->order_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3" style="width: 32px; height:32px; display:flex; align-items:center; justify-content:center;">
                                                <i class="fa-solid fa-user-ninja small"></i>
                                            </div>
                                            <div class="fw-bold small">{{ $delivery->driver->name ?? 'Unassigned' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge border border-2 px-3 py-2 rounded-pill 
                                            @if($delivery->status == 'Delivered') border-success bg-success bg-opacity-10 text-success 
                                            @elseif($delivery->status == 'In Progress') border-primary bg-primary bg-opacity-10 text-primary
                                            @else border-dark bg-dark bg-opacity-10 text-dark @endif">
                                            {{ $delivery->status }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $delivery->updated_at->diffForHumans() }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold">Track Live</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-5 text-muted">No transportation records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            {{ $deliveries->links() }}
        </div>
    </div>
</div>
@endsection
