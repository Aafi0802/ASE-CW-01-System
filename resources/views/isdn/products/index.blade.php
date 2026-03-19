@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Master Product Catalog</h1>
            <div class="text-muted small">Global product registry and category alignment</div>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fa-solid fa-plus me-2"></i> Add New Product</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm border-start border-4 border-success mb-4">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
        <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Products Registry</h5>
            <div class="input-group" style="width: 250px;">
                <span class="input-group-text bg-light border-end-0 rounded-start-pill"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" class="form-control bg-light border-start-0 rounded-end-pill shadow-none" placeholder="Filter inventory...">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-hover align-middle">
                    <thead class="bg-light text-muted small">
                    <tr>
                        <th class="ps-4">Product View</th>
                        <th>Name</th>
                        <th>Classification Hierarchy</th>
                        <th class="text-end">UNIT PRICE</th>
                        <th class="text-end pe-4">Catalog Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td class="ps-4">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #e2e8f0;" class="rounded-3 shadow-sm">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted shadow-sm border" style="width: 50px; height: 50px;">
                                        <i class="fa-solid fa-box-open"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $product->name }}</div>
                                <div class="text-muted small">REF-PRO-{{ $product->id }}</div>
                            </td>
                            <td>
                                @if($product->category)
                                    @if($product->category->parent)
                                        <span class="badge bg-indigo-100 text-indigo-700 fw-bold border border-indigo-200" style="background:#eef2ff; color:#4338ca;">{{ $product->category->parent->name }}</span>
                                        <i class="fa-solid fa-chevron-right mx-1 small text-muted"></i>
                                    @endif
                                    <span class="badge bg-slate-100 text-slate-700 border border-slate-200" style="background:#f1f5f9; color:#475569;">{{ $product->category->name }}</span>
                                @else
                                    <span class="text-muted small italic">Uncategorized</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="fw-bold text-dark fs-6">Rs. {{ number_format($product->price, 2) }}</div>
                                @if($product->promo_price)
                                    <div class="text-danger small fw-bold">PROMO: Rs. {{ number_format($product->promo_price, 2) }}</div>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group rounded-pill border overflow-hidden shadow-sm">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-white border-0 px-3"><i class="fa-solid fa-pen-to-square text-primary"></i></a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Note: This will also affect inventory records. Proceed?');">
                                        @csrf 
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-white border-0 px-3 border-start"><i class="fa-solid fa-trash text-danger"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
