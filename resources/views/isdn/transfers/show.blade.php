@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Stock Transfer #{{ $stockTransfer->id }}</h1>
        <a href="{{ route('stock-transfers.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-semibold">Details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Product</dt>
                        <dd class="col-sm-8">{{ $stockTransfer->product->name }}</dd>

                        <dt class="col-sm-4">From RDC</dt>
                        <dd class="col-sm-8">{{ $stockTransfer->fromRdcCenter->code }}</dd>

                        <dt class="col-sm-4">To RDC</dt>
                        <dd class="col-sm-8">{{ $stockTransfer->toRdcCenter->code }}</dd>

                        <dt class="col-sm-4">Quantity</dt>
                        <dd class="col-sm-8">{{ $stockTransfer->quantity }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><span class="badge bg-secondary">{{ $stockTransfer->status }}</span></dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-semibold">Update Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('stock-transfers.update', $stockTransfer) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                @foreach(['Pending','Approved','Dispatched','Received','Cancelled'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $stockTransfer->status) === $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

