@extends('layouts.storefront')

@section('content')
    <div class="hero-banner mb-5">
        <h1 class="display-5 fw-bold mb-3"><i class="fa-solid fa-water me-3"></i>Premium Drinking Water & Essentials</h1>
        <p class="fs-4 fw-light mb-4 text-white-50">IslandLink brings fresh, authentic, and naturally pure spring water along with household essentials directly to your doorstep.</p>
        <a href="#shop" class="btn btn-light btn-lg text-primary fw-bold px-4 py-2 mt-2 shadow-sm">
            <i class="fa-solid fa-basket-shopping me-2"></i> Shop Products Now
        </a>
    </div>

    <!-- Category Section -->
    <div class="mb-5">
        <h2 class="h3 fw-bold text-dark mb-4 border-bottom pb-3"><i class="fa-solid fa-layer-group text-primary me-2"></i> Our Categories</h2>
        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 12px;">
                        <div style="height: 120px; background: url('{{ $category->image }}') center/cover no-repeat;">
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.4);">
                                <h4 class="text-white fw-bold mb-0">{{ $category->name }}</h4>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <p class="text-muted small mb-2">{{ $category->description }}</p>
                            @if($category->children->count())
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($category->children as $child)
                                        <span class="badge bg-light text-primary border border-primary border-opacity-25 px-2 py-1">{{ $child->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="shop" class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
        <h2 class="h3 fw-bold text-dark mb-0"><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i> All Products</h2>
        <div class="text-muted small"><i class="fa-solid fa-shield-halved text-success me-1"></i> Quality guaranteed</div>
    </div>

    <div class="row g-4 mb-5">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 product-card border-0 shadow-sm">
                    <div class="product-img bg-light" style="position: relative;">
                        @if($product->image)
                            <img src="{{ $product->image }}" class="img-fluid w-100 h-100" alt="{{ $product->name }}" style="object-fit: cover;">
                        @else
                            <i class="fa-solid fa-bottle-water text-primary opacity-25"></i>
                        @endif
                        @if($product->effective_price < $product->price)
                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 shadow-sm px-3 py-2">PROMO</span>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1">{{ $product->category->name }}</span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-1">{{ $product->name }}</h5>
                        <p class="text-muted small mb-3 flex-grow-1">{{ $product->description }}</p>

                        <div class="mt-auto d-flex justify-content-between align-items-end pt-3 border-top">
                            <div>
                                <span class="price-tag fs-4 fw-bold text-dark">Rs. {{ number_format($product->effective_price, 2) }}</span>
                                @if($product->effective_price < $product->price)
                                    <div class="text-muted text-decoration-line-through small">Rs. {{ number_format($product->price, 2) }}</div>
                                @endif
                            </div>
                            
                            @auth
                                @if(auth()->user()->role?->slug === 'customer')
                                    <button onclick="addToCart({{ $product->id }})" class="btn btn-theme px-3 rounded-pill shadow-sm">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Add
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary px-3 rounded-pill fw-bold btn-sm">Sign in to buy</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert bg-white shadow-sm border-0 py-5 text-center text-muted rounded-4">
                    <i class="fa-solid fa-box-open fs-1 text-secondary opacity-50 mb-3"></i>
                    <h4>Store is empty</h4>
                    <p>There are no products available for sale right now. Check back later!</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection
