@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Stock Transfers</h1>
        <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary btn-sm">New transfer</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>From RDC</th>
                        <th>To RDC</th>
                        <th class="text-end">Qty</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($transfers as $transfer)
                        <tr>
                            <td>{{ $transfer->id }}</td>
                            <td>{{ $transfer->product->name }}</td>
                            <td>{{ $transfer->fromRdcCenter->code }}</td>
                            <td>{{ $transfer->toRdcCenter->code }}</td>
                            <td class="text-end">{{ $transfer->quantity }}</td>
                            <td><span class="badge bg-secondary">{{ $transfer->status }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('stock-transfers.show', $transfer) }}" class="btn btn-outline-primary btn-sm">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No stock transfers.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $transfers->links() }}
    </div>
@endsection

