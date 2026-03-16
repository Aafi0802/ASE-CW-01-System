@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Inventory</h1>
        <div class="text-muted small">Stock tracking per RDC with low stock alerts.</div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>RDC</th>
                        <th>Product</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Reorder</th>
                        <th>Alert</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($inventories as $inv)
                        @php($low = $inv->quantity <= $inv->reorder_level)
                        <tr class="{{ $low ? 'table-warning' : '' }}">
                            <td>{{ $inv->rdcCenter->code }}</td>
                            <td>{{ $inv->product->name }}</td>
                            <td class="text-end">{{ $inv->quantity }}</td>
                            <td class="text-end">{{ $inv->reorder_level }}</td>
                            <td>
                                @if($low)
                                    <span class="badge bg-warning text-dark">Low stock</span>
                                @else
                                    <span class="text-muted">OK</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No inventory records.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $inventories->links() }}
    </div>
@endsection

