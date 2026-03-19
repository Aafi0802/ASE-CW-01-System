@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">My Delivery Routes</h1>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Tracking</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Scheduled</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td>{{ $delivery->tracking_code ?? '-' }}</td>
                            <td>{{ $delivery->order->order_number }}</td>
                            <td>{{ $delivery->order->user->name }}</td>
                            <td>{{ optional($delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</td>
                            <td>{{ $delivery->status }}</td>
                            <td>
                                <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-outline-primary">View & Update</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No assigned deliveries.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

