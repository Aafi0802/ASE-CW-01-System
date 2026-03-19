@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Sales & Operations Reports</h1>
            <div class="text-muted">Global and Sub-Outlet performance metrics</div>
        </div>
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm">🖨️ Print Report</button>
    </div>

    <!-- Global Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 bg-primary text-white">
                <div class="card-body">
                    <div class="text-white-50">Total Global Revenue</div>
                    <div class="h2 mb-0">Rs. {{ number_format($totalRevenue, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 bg-success text-white">
                <div class="card-body">
                    <div class="text-white-50">Total Successful Deliveries</div>
                    <div class="h2 mb-0">{{ $deliveredOrders }} / {{ $totalOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 bg-info text-white">
                <div class="card-body">
                    <div class="text-white-50">Active Sub Outlets</div>
                    <div class="h2 mb-0">{{ $outlets->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Outlet Breakdowns -->
    <div class="card">
        <div class="card-header fw-semibold bg-light">
            Separate Reports per Sub Outlet
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-hover">
                    <thead>
                    <tr>
                        <th>Outlet Code</th>
                        <th>Outlet Name</th>
                        <th class="text-end">Total Orders</th>
                        <th class="text-end">Completed</th>
                        <th class="text-end text-success">Total Revenue generated</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($outlets as $outlet)
                        <tr>
                            <td class="fw-bold">{{ $outlet->code }}</td>
                            <td>{{ $outlet->name }}</td>
                            <td class="text-end">{{ $outlet->orders_count }}</td>
                            <td class="text-end">{{ $outlet->completed }}</td>
                            <td class="text-end fw-semibold text-success">Rs. {{ number_format($outlet->revenue, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="text-end fw-bold">Grand Totals:</td>
                            <td class="text-end fw-bold">{{ $outlets->sum('orders_count') }}</td>
                            <td class="text-end fw-bold">{{ $outlets->sum('completed') }}</td>
                            <td class="text-end fw-bold text-success">Rs. {{ number_format($outlets->sum('revenue'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
