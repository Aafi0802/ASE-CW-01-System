@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">New Stock Transfer</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('stock-transfers.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Product</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Select product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                    {{ $product->sku }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">From RDC</label>
                        <select name="from_rdc_center_id" class="form-select" required>
                            <option value="">-- From --</option>
                            @foreach($rdcCenters as $rdc)
                                <option value="{{ $rdc->id }}" @selected(old('from_rdc_center_id') == $rdc->id)>
                                    {{ $rdc->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To RDC</label>
                        <select name="to_rdc_center_id" class="form-select" required>
                            <option value="">-- To --</option>
                            @foreach($rdcCenters as $rdc)
                                <option value="{{ $rdc->id }}" @selected(old('to_rdc_center_id') == $rdc->id)>
                                    {{ $rdc->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" min="1" class="form-control" value="{{ old('quantity', 1) }}" required>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-primary">Request transfer</button>
                    <a href="{{ route('stock-transfers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

