@extends('layouts.storefront')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
        <h2 class="h3 fw-bold text-dark mb-0"><i class="fa-solid fa-shopping-cart text-primary me-2"></i> Your Shopping Cart</h2>
        <a href="{{ route('storefront.index') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i> Continue Shopping</a>
    </div>

    @if(empty($cart))
        <div class="card border-0 shadow-sm py-5 text-center">
            <div class="card-body py-5">
                <i class="fa-solid fa-basket-shopping fs-1 text-muted opacity-25 mb-3"></i>
                <h4 class="fw-bold">Your cart is completely empty</h4>
                <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('storefront.index') }}" class="btn btn-theme px-4 py-2"><i class="fa-solid fa-arrow-right me-2"></i> Browse Products</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach($cart as $id => $item)
                                <li class="list-group-item p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 col-3">
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                                <i class="fa-solid fa-bottle-water text-primary fs-3 opacity-50"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-4">
                                            <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>
                                            <div class="text-success fw-semibold">Rs. {{ number_format($item['price'], 2) }} each</div>
                                        </div>
                                        <div class="col-md-4 col-5 text-end text-md-center mt-3 mt-md-0">
                                            <div class="input-group input-group-sm d-inline-flex border rounded" style="width: auto;">
                                                <form action="{{ route('storefront.cart.update') }}" method="POST" class="d-inline">
                                                    @csrf <input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="action" value="minus">
                                                    <button class="btn btn-light border-0 px-3"><i class="fa-solid fa-minus text-secondary"></i></button>
                                                </form>
                                                
                                                <div class="form-control text-center fw-bold border-0 bg-white" style="width: 50px;">{{ $item['quantity'] }}</div>
                                                
                                                <form action="{{ route('storefront.cart.update') }}" method="POST" class="d-inline">
                                                    @csrf <input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="action" value="plus">
                                                    <button class="btn btn-light border-0 px-3"><i class="fa-solid fa-plus text-secondary"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-12 text-end mt-3 mt-md-0">
                                            <div class="fw-bold fs-5">Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                            <form action="{{ route('storefront.cart.update') }}" method="POST" class="mt-1">
                                                @csrf <input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="action" value="remove">
                                                <button class="btn btn-link text-danger text-decoration-none p-0 small fw-semibold"><i class="fa-solid fa-trash-can me-1"></i> Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Order Summary</h4>
                        
                        <div class="d-flex justify-content-between mb-2 text-muted">
                            <span>Subtotal</span>
                            <span>Rs. {{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Delivery</span>
                            <span class="text-success fw-semibold">Free</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold text-dark">Total</span>
                            <span class="fs-4 fw-bold text-primary">Rs. {{ number_format($total, 2) }}</span>
                        </div>
                        
                        <a href="{{ route('storefront.checkout') }}" class="btn btn-theme w-100 py-3 fs-5 mb-3">
                            <i class="fa-solid fa-lock me-2"></i> Proceed to Checkout
                        </a>
                        
                        <form action="{{ route('storefront.cart.clear') }}" method="POST" onsubmit="return confirm('Clear your entire cart?');">
                            @csrf
                            <button class="btn btn-light w-100 text-muted fw-semibold"><i class="fa-solid fa-rotate-left me-2"></i> Clear Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
