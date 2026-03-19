@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Administrative Dashboard</h1>
            <div class="text-muted small">Systems Overview & Sales Analytics (ISDN Master)</div>
        </div>
        <div>
            <button class="btn btn-light rounded-pill border me-2"><i class="fa-solid fa-calendar me-2"></i> Custom Range</button>
            <button class="btn btn-primary rounded-pill shadow-sm"><i class="fa-solid fa-file-export me-2"></i> Export Data</button>
        </div>
    </div>

    <!-- Quick Stats Cards (Modern Style) -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card p-4 border-0 shadow-sm" style="background: linear-gradient(to right, #ffffff, #f1f5f9);">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-bold mb-1 text-uppercase">Sales (30d)</div>
                        <div class="h3 fw-bold mb-0">Rs. {{ number_format($kpis['sales_30d'], 2) }}</div>
                        <div class="text-success small fw-bold mt-2"><i class="fa-solid fa-arrow-trend-up me-1"></i> +12.5%</div>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 shadow-sm">
                        <i class="fa-solid fa-sack-dollar fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-bold mb-1 text-uppercase">Total Orders</div>
                        <div class="h3 fw-bold mb-0">{{ $kpis['orders_30d'] }}</div>
                        <div class="text-primary small fw-bold mt-2"><i class="fa-solid fa-circle-check me-1"></i> Processed</div>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 shadow-sm">
                        <i class="fa-solid fa-cart-shopping fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-bold mb-1 text-uppercase">Pending Shipping</div>
                        <div class="h3 fw-bold mb-0 text-warning">{{ $kpis['deliveries_pending'] }}</div>
                        <div class="text-muted small fw-bold mt-2"><i class="fa-solid fa-truck-fast me-1"></i> Scheduled</div>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-4 shadow-sm">
                        <i class="fa-solid fa-stopwatch fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 border-0 shadow-sm border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-bold mb-1 text-uppercase">Stock Alerts</div>
                        <div class="h3 fw-bold mb-0 text-danger">{{ $kpis['low_stock'] }}</div>
                        <div class="text-danger small fw-bold mt-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Critical levels</div>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4 shadow-sm">
                        <i class="fa-solid fa-boxes-packing fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row g-4 mt-1">
        <div class="col-lg-12">
            <div class="card p-4 border-0 shadow-sm bg-white" style="border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Sales Performance (30 Days)</h5>
                    <div class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">System Gross Revenue</div>
                </div>
                <canvas id="salesChart" height="90"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Tables -->
    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Sales Activity</h5>
                    <a href="{{ route('orders.index') }}" class="btn btn-link text-primary p-0 text-decoration-none fw-bold small">Go to Orders <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4 py-3"># ORDER</th>
                                    <th>CUSTOMER</th>
                                    <th>STATUS</th>
                                    <th class="text-end pe-4">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="ps-4">
                                            <a href="{{ route('orders.show', $order) }}" class="fw-bold text-dark text-decoration-none">
                                                {{ $order->order_number }}
                                            </a>
                                            <div class="text-muted small">{{ $order->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="fw-medium">{{ $order->user->name }}</td>
                                        <td>
                                            <span class="badge border border-2 px-3 py-2 rounded-pill border-primary bg-primary bg-opacity-10 text-primary small">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4 fw-bold text-dark">Rs. {{ number_format($order->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-5 text-muted">No sales activity reported yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px;">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Inventory Health</h5>
                    <a href="{{ route('inventory.index') }}" class="btn btn-link text-danger p-0 text-decoration-none fw-bold small">Restock All <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4 py-3">CENTER</th>
                                    <th>PRODUCT</th>
                                    <th class="text-end">QTY</th>
                                    <th class="text-end pe-4">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStock as $inv)
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">{{ $inv->rdcCenter->code }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $inv->product->name }}</div>
                                            <div class="text-muted small">Limit: {{ $inv->reorder_level }}</div>
                                        </td>
                                        <td class="text-end fw-bold text-danger">{{ $inv->quantity }}</td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1">Critical</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-5 text-muted">All inventory levels are healthy.</td></tr>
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

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Gross Sales',
                        data,
                        borderColor: '#4f46e5',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const {ctx, chartArea} = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                            gradient.addColorStop(0, 'rgba(79, 70, 229, 0)');
                            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.2)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.4,
                        borderWidth: 4,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            grid: { borderDash: [5, 5], color: '#e2e8f0' },
                            ticks: { font: { weight: 'bold' } }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { font: { weight: 'bold' } }
                        }
                    },
                },
            });
        });
    </script>
    @endpush
@endsection
