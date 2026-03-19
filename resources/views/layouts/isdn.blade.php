<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IslandLink ISDN') }} | Admin Portals</title>

    <!-- UI Core -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-brand: #4f46e5;
            --primary-light: #eef2ff;
            --sidebar-width: 260px;
            --surface: #ffffff;
            --bg-master: #f8fafc;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-master);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-wrapper {
            display: flex;
            flex: 1;
        }
        /* Sidebar Design */
        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            color: white;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 24px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            font-weight: 500;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.05);
        }
        .sidebar .nav-link.active {
            background: var(--primary-brand);
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        /* Layout Content */
        .content-area {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
        }
        .top-navbar {
            background: white;
            padding: 16px 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-left: var(--sidebar-width);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Modern Elements */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .btn-primary {
            background: var(--primary-brand);
            border-color: var(--primary-brand);
        }
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }
        .table {
            --bs-table-hover-bg: #f8fafc;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 0.5px;
        }
        .logo-area {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .content-area, .top-navbar { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar d-none d-lg-block">
    <a href="{{ route('dashboard') }}" class="logo-area">
        <i class="fa-solid fa-water-ladder text-info me-2"></i>
        <span>ISDN.</span>
    </a>

    <nav class="nav flex-column">
        @auth
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-chart-pie"></i> Overview
            </a>
            
            <a class="nav-link {{ request()->routeIs('storefront.index') ? '' : '' }}" href="{{ route('storefront.index') }}">
                <i class="fa-solid fa-shop"></i> View Storefront
            </a>

            @if(in_array(auth()->user()->role?->slug, ['admin', 'rdc_staff']))
                <div class="mt-4 mb-2 small text-uppercase text-muted fw-bold ps-3" style="letter-spacing: 1px; font-size: 0.7rem;">Inventory</div>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="fa-solid fa-box-archive"></i> Master Catalog
                </a>
                <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                    <i class="fa-solid fa-boxes-stacked"></i> Stock Levels
                </a>
                <a class="nav-link {{ request()->routeIs('stock-transfers.*') ? 'active' : '' }}" href="{{ route('stock-transfers.index') }}">
                    <i class="fa-solid fa-truck-ramp-box"></i> Stock Transfers
                </a>
            @endif

            <div class="mt-4 mb-2 small text-uppercase text-muted fw-bold ps-3" style="letter-spacing: 1px; font-size: 0.7rem;">Operations</div>
            
            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Sales Orders
            </a>
            <a class="nav-link {{ request()->routeIs('deliveries.*') ? 'active' : '' }}" href="{{ route('deliveries.index') }}">
                <i class="fa-solid fa-route"></i> Deliveries
            </a>

            @if(in_array(auth()->user()->role?->slug, ['admin', 'logistics_staff']))
                <a class="nav-link {{ request()->routeIs('driver.routes') ? 'active' : '' }}" href="{{ route('driver.routes') }}">
                    <i class="fa-solid fa-map-location-dot"></i> Live Routes
                </a>
            @endif

            @if(auth()->user()->role?->slug === 'admin')
                <div class="mt-4 mb-2 small text-uppercase text-muted fw-bold ps-3" style="letter-spacing: 1px; font-size: 0.7rem;">Administration</div>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="fa-solid fa-chart-line"></i> Analytics Reports
                </a>
                <a class="nav-link {{ request()->routeIs('returns.index') ? 'active' : '' }}" href="{{ route('returns.index') }}">
                    <i class="fa-solid fa-rotate-left"></i> Returns & Damaged
                </a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="fa-solid fa-users-gear"></i> Users & Staff
                </a>
                <a class="nav-link {{ request()->routeIs('admin.rdcs.*') ? 'active' : '' }}" href="{{ route('admin.rdcs.index') }}">
                    <i class="fa-solid fa-industry"></i> Regional RDC Hubs
                </a>
              
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="fa-solid fa-tags"></i> Categories
                </a>
                <a class="nav-link {{ request()->routeIs('admin.permissions') ? 'active' : '' }}" href="{{ route('admin.permissions') }}">
                    <i class="fa-solid fa-shield-halved"></i> Permissions
                </a>
            @endif
        @endauth
    </nav>
</aside>

<header class="top-navbar bg-white border-bottom shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn btn-light d-lg-none me-2"><i class="fa-solid fa-bars"></i></button>
        <span class="fw-bold text-muted small d-none d-md-inline">System / {{ Str::title(request()->segment(1) ?: 'Dashboard') }}</span>
    </div>
    
    <div class="d-flex align-items-center">
        @auth
            <div class="dropdown me-3">
                <button class="btn btn-outline-light text-dark rounded-pill shadow-none fw-bold" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-circle-user me-2 text-primary"></i> {{ auth()->user()->name }}
                    <span class="badge bg-primary bg-opacity-10 text-primary ms-2">{{ auth()->user()->role?->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 p-2" style="border-radius: 12px;">
                    <li><a class="dropdown-item py-2 px-3 rounded-3" href="{{ route('profile.edit') }}"><i class="fa-solid fa-gear me-2"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item py-2 px-3 rounded-3 text-danger fw-bold"><i class="fa-solid fa-power-off me-2"></i> Sign Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</header>

<main class="content-area">
    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm border-start border-4 border-success d-flex align-items-center mb-4" role="alert">
            <i class="fa-solid fa-circle-check fs-4 me-3 text-success"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif
    
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger border-0 shadow-sm border-start border-4 border-danger mb-4">
            <div class="fw-bold mb-1">Attention Required:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
