@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Delivery {{ $delivery->tracking_code ?? ('#'.$delivery->id) }}</h1>
            <div class="text-muted">Order: <a href="{{ route('orders.show', $delivery->order) }}">{{ $delivery->order->order_number }}</a></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header fw-semibold">Status</div>
                <div class="card-body">
                    <div class="mb-2"><span class="text-muted">Current:</span> <span class="badge bg-secondary">{{ $delivery->status }}</span></div>
                    <div class="mb-2"><span class="text-muted">Scheduled:</span> {{ optional($delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</div>
                    <div class="mb-2"><span class="text-muted">Delivered:</span> {{ optional($delivery->delivered_at)->format('Y-m-d H:i') ?? '-' }}</div>
                    <div><span class="text-muted">Route notes:</span> {{ $delivery->route_notes ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header fw-semibold">Update (Logistics)</div>
                <div class="card-body">
                    @if(auth()->user()?->role?->slug === 'logistics_staff' || auth()->user()?->role?->slug === 'admin')
                        <form method="POST" action="{{ route('deliveries.update', $delivery) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    @foreach(['Scheduled','In Transit','Delivered','Failed'] as $st)
                                        <option value="{{ $st }}" @selected(old('status', $delivery->status) === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Route notes</label>
                                <input class="form-control" name="route_notes" value="{{ old('route_notes', $delivery->route_notes) }}">
                            </div>

                            <button class="btn btn-primary">Save</button>
                        </form>
                    @else
                        <div class="text-muted">You don’t have permission to update deliveries.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

