@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Product Catalog</h1>
            <div class="text-muted">Browse available products and promotions.</div>
        </div>
        @auth
            @if(auth()->user()->primaryRole?->slug === 'customer')
                <a class="btn btn-primary btn-sm" href="{{ route('orders.create') }}">Place an order</a>
            @endif
        @endauth
    </div>

    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <span class="badge bg-light text-dark">{{ $product->category->name }}</span>
                        </div>
                        <div class="text-muted small">SKU: {{ $product->sku }}</div>
                        @if($product->description)
                            <p class="mt-2 mb-2">{{ $product->description }}</p>
                        @endif
                        <div class="mt-2">
                            <div class="fw-semibold">
                                {{ number_format($product->effective_price, 2) }}
                                @if($product->effective_price < $product->price)
                                    <span class="text-muted text-decoration-line-through ms-1">{{ number_format($product->price, 2) }}</span>
                                    <span class="badge bg-warning text-dark ms-1">Promo</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">No active products available.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
@endsection

