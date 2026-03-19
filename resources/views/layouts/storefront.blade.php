<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IslandLink Marketplace</title>
    <!-- Modern UI dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-theme: #4f46e5;
            --primary-hover: #4338ca;
            --background: #f8fafc;
        }
        body {
            background-color: var(--background);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-theme) !important;
            letter-spacing: -0.5px;
        }
        .nav-link {
            font-weight: 500;
            color: #475569 !important;
        }
        .nav-link:hover {
            color: var(--primary-theme) !important;
        }
        .btn-theme {
            background-color: var(--primary-theme);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .btn-theme:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-1px);
        }
        .cart-badge {
            position: absolute;
            top: 0px;
            right: -5px;
            transform: translate(50%, -50%);
            font-size: 0.65rem;
            padding: 3px 6px;
        }
        .hero-banner {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            border-radius: 16px;
            padding: 60px 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
        }
        .product-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            overflow: hidden;
            background: white;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .product-img {
            height: 200px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 3rem;
        }
        .price-tag {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1e293b;
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top py-3">
    <div class="container">
        <a class="navbar-brand fs-3" href="{{ route('storefront.index') }}">
            <i class="fa-solid fa-water me-2"></i>IslandLink
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#storeNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="storeNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link mx-2 {{ request()->routeIs('storefront.index') ? 'text-primary fw-bold border-bottom border-primary border-2' : '' }}" href="{{ route('storefront.index') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link mx-2 {{ request()->is('storefront/cart*') ? 'text-primary fw-bold' : '' }}" href="{{ route('storefront.cart') }}">Cart</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link mx-2 {{ request()->routeIs('dashboard') ? 'text-primary fw-bold border-bottom border-primary border-2' : '' }}" href="{{ route('dashboard') }}">My Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link mx-2 {{ request()->routeIs('orders.*') ? 'text-primary fw-bold border-bottom border-primary border-2' : '' }}" href="{{ route('orders.index') }}">My Orders</a></li>
                @endauth
            </ul>

            <div class="d-flex align-items-center">
                @auth
                    @if(auth()->user()->role?->slug === 'customer')
                        <a href="{{ route('storefront.cart') }}" class="btn btn-light position-relative me-3 rounded-circle p-2 shadow-sm border" style="width:45px; height:45px; display:flex; align-items:center; justify-content:center;">
                            <i class="fa-solid fa-shopping-cart text-dark fs-5"></i>
                            @php $cartCount = collect(session()->get('cart', []))->sum('quantity'); @endphp
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" id="cart-counter" style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('storefront.cart') }}" class="btn btn-light position-relative me-3 rounded-circle p-2 shadow-sm border" style="width:45px; height:45px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-shopping-cart text-dark fs-5"></i>
                        @php $cartCount = collect(session()->get('cart', []))->sum('quantity'); @endphp
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" id="cart-counter" style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                            {{ $cartCount }}
                        </span>
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-dark me-3">Log in</a>
                    <a href="{{ route('register') }}" class="btn-theme text-decoration-none text-white shadow-sm">Sign up</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle rounded-pill px-4 shadow-sm border-2 fw-bold" data-bs-toggle="dropdown">
                            <i class="fa-regular fa-user me-2"></i> {{ explode(' ', auth()->user()->name)[0] }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-2" style="border-radius: 12px; min-width: 200px;">
                            <li class="p-2 border-bottom mb-2 text-center">
                                <span class="fw-bold d-block">{{ auth()->user()->name }}</span>
                                <span class="text-muted small">{{ auth()->user()->role?->name }}</span>
                            </li>
                            <li><a class="dropdown-item py-2 px-3 rounded-3" href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge me-2 text-muted"></i> Dashboard</a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded-3" href="{{ route('orders.index') }}"><i class="fa-solid fa-receipt me-2 text-muted"></i> My Orders</a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded-3 {{ request()->routeIs('profile.edit') ? 'active bg-primary text-white' : '' }}" href="{{ route('profile.edit') }}"><i class="fa-solid fa-gear me-2 text-muted"></i> Account Settings</a></li>
                            @if(in_array(auth()->user()->role?->slug, ['admin', 'rdc_staff', 'logistics_staff']))
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 px-3 rounded-3 text-primary fw-bold" href="{{ route('dashboard') }}"><i class="fa-solid fa-shield-halved me-2"></i> Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item py-2 px-3 rounded-3 text-danger fw-bold"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container mb-5" style="margin-top: 30px;">
    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4"><i class="fa-solid fa-check-circle me-2"></i> {{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4"><i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}</div>
    @endif
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-semibold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i> Please fix the following errors:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white text-center py-4 mt-5 border-top">
    <div class="container text-muted small">
        <div class="fw-bold fs-5 text-dark mb-2"><i class="fa-solid fa-water me-2"></i>IslandLink</div>
        <p class="mb-0">&copy; {{ date('Y') }} IslandLink Logistics. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
<script>
    // Global function to add to cart asynchronously
    function addToCart(productId, qtyBtnId) {
        let qty = 1;
        if (qtyBtnId) {
            qty = document.getElementById(qtyBtnId).value;
        }
        
        fetch('/storefront/add-to-cart/' + productId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: qty })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const counter = document.getElementById('cart-counter');
                counter.innerText = data.cartCount;
                counter.style.display = 'block';
                
                // Show a quick visual feedback toast
                const toast = document.createElement('div');
                toast.className = 'position-fixed bottom-0 end-0 p-3';
                toast.style.zIndex = "11";
                toast.innerHTML = `<div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                  <div class="d-flex">
                    <div class="toast-body fw-semibold"><i class="fa-solid fa-check-circle me-2"></i> Item added to cart!</div>
                  </div>
                </div>`;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 2500);
            }
        });
    }
</script>
</body>
</html>
