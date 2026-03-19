@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Dashboard</h1>
            <div class="text-muted">IslandLink Sales Distribution Management System (ISDN)</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Orders (30d)</div>
                    <div class="fs-4 fw-semibold">{{ $kpis['orders_30d'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Sales (30d)</div>
                    <div class="fs-4 fw-semibold">{{ number_format($kpis['sales_30d'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Low stock items</div>
                    <div class="fs-4 fw-semibold">{{ $kpis['low_stock'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Deliveries pending</div>
                    <div class="fs-4 fw-semibold">{{ $kpis['deliveries_pending'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header fw-semibold">Sales last 30 days</div>
                <div class="card-body">
                    <canvas id="salesChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-semibold">Recent Orders</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                                    <td class="text-end">{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No orders yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-semibold">Low Stock Alerts</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                            <tr>
                                <th>RDC</th>
                                <th>Product</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Reorder</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($lowStock as $inv)
                                <tr>
                                    <td>{{ $inv->rdcCenter->code }}</td>
                                    <td>{{ $inv->product->name }}</td>
                                    <td class="text-end">{{ $inv->quantity }}</td>
                                    <td class="text-end">{{ $inv->reorder_level }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No low stock items.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;

        const labels = @json($salesByDay['labels'] ?? []);
        const data = @json($salesByDay['values'] ?? []);

        if (labels.length === 0) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Sales',
                    data,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,0.15)',
                    fill: true,
                    tension: 0.2,
                }],
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });
    });
</script>
@endpush
@endsection

