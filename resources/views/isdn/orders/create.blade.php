@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">Place Order</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select RDC (fulfilment)</label>
                    <select name="rdc_center_id" class="form-select" required>
                        <option value="">-- Select --</option>
                        @foreach($rdcCenters as $rdc)
                            <option value="{{ $rdc->id }}" @selected(old('rdc_center_id') == $rdc->id)>
                                {{ $rdc->code }} - {{ $rdc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th style="width: 140px">Qty</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="text-muted small">{{ $product->category->name }} • SKU {{ $product->sku }}</div>
                                </td>
                                <td class="text-end">{{ number_format($product->effective_price, 2) }}</td>
                                <td>
                                    <input
                                        type="number"
                                        min="0"
                                        class="form-control form-control-sm"
                                        name="items[{{ $product->id }}]"
                                        value="{{ old('items.'.$product->id, 0) }}"
                                    >
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Submit order</button>
                    <a class="btn btn-outline-secondary" href="{{ route('orders.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

