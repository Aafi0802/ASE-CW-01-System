@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Delivery Tracking</h1>
        <form class="d-flex gap-2" method="GET" action="{{ route('deliveries.index') }}">
            <input name="q" class="form-control form-control-sm" placeholder="Search tracking/order..." value="{{ request('q') }}">
            <button class="btn btn-outline-secondary btn-sm">Search</button>
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Tracking</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Scheduled</th>
                        <th>Driver</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td>{{ $delivery->tracking_code ?? '-' }}</td>
                            <td><a href="{{ route('orders.show', $delivery->order) }}">{{ $delivery->order->order_number }}</a></td>
                            <td><span class="badge bg-secondary">{{ $delivery->status }}</span></td>
                            <td>{{ optional($delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</td>
                            <td>{{ $delivery->driver?->name ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('deliveries.show', $delivery) }}">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No deliveries found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $deliveries->links() }}
    </div>
@endsection

