@extends('layouts.storefront')

@section('content')
<div class="row g-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border-radius: 20px;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name }}!</h2>
                    <p class="mb-0 opacity-75 fs-5">Track your orders, reorder your favorites, and enjoy our premium services.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('storefront.index') }}" class="btn btn-light btn-lg rounded-pill fw-bold text-primary px-4 shadow-sm">
                        <i class="fa-solid fa-basket-shopping me-2"></i> Start Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px;">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                    <i class="fa-solid fa-box-open fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Orders</div>
                    <div class="fs-4 fw-bold">{{ auth()->user()->orders()->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px;">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                    <i class="fa-solid fa-truck-fast fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Ongoing Deliveries</div>
                    <div class="fs-4 fw-bold">{{ auth()->user()->orders()->whereIn('status', ['Confirmed', 'Shipped'])->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px;">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                    <i class="fa-solid fa-wallet fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Spent</div>
                    <div class="fs-4 fw-bold">Rs. {{ number_format(auth()->user()->orders()->sum('total_amount'), 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 20px;">
            <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-link text-primary text-decoration-none fw-bold small">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4">Order #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('orders.show', $order) }}" class="fw-bold text-dark text-decoration-none">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge border border-2 px-3 py-2 rounded-pill 
                                            @if($order->status == 'Delivered') border-success bg-success bg-opacity-10 text-success @else border-primary bg-primary bg-opacity-10 text-primary @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold">Rs. {{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" style="width: 150px;" class="mb-3 opacity-25">
                                        <p class="text-muted mb-0">No orders found yet. Start shopping!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Summary Sidebar -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
            <div class="bg-dark p-4 text-center">
                <div class="rounded-circle bg-white bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-regular fa-user text-white fs-1"></i>
                </div>
                <h6 class="text-white fw-bold mb-1">{{ auth()->user()->name }}</h6>
                <p class="text-white-50 small mb-0">{{ auth()->user()->email }}</p>
            </div>
            <div class="card-body p-4">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary w-100 rounded-pill fw-bold mb-3">
                    <i class="fa-solid fa-gear me-2"></i> Account Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger w-100 rounded-pill fw-bold">
                        <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Help Widget -->
        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: #eef2ff;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2">Need Help?</h6>
                <p class="small text-muted mb-3">Our support team is always here for you. Check our FAQs or message us.</p>
                <a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-bold">Contact Support <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
