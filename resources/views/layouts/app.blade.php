<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | ISDN Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex-shrink-0 flex flex-col fixed h-full z-20">
        <div class="p-6 flex items-center justify-center border-b border-slate-800">
            <span class="text-2xl font-bold tracking-wider text-blue-400">ISDN</span>
            <span class="ml-2 text-sm font-semibold text-slate-400 uppercase tracking-widest">Master</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            @php
                $user = auth()->user();
            @endphp

            <!-- Admin Links -->
            @if($user->hasAnyRole(['hq_admin', 'hq_manager']))
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest px-2 mb-2">Central HQ</div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Dashboard
                </a>
                @role('hq_admin')
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Users
                </a>
                @endrole
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.products.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Products
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.reports.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Reports
                </a>
                @role('hq_admin')
                <a href="{{ route('admin.audit.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.audit.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Audit Logs
                </a>
                @endrole
                <div class="my-4 border-t border-slate-800"></div>
            @endif

            <!-- RDC Staff Links -->
            @if($user->hasAnyRole(['rdc_manager', 'rdc_clerk']))
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest px-2 mb-2">RDC Operations</div>
                <a href="{{ route('staff.rdc.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('staff.rdc.dashboard') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('staff.orders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('staff.orders.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Orders
                </a>
                <a href="{{ route('staff.inventory.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('staff.inventory.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Inventory
                </a>
                <a href="{{ route('staff.transfers.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('staff.transfers.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Transfers
                </a>
                <div class="my-4 border-t border-slate-800"></div>
            @endif

            <!-- Logistics Links -->
            @if($user->hasAnyRole(['logistics_officer', 'hq_manager']))
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest px-2 mb-2">Logistics Control</div>
                @if($user->hasRole('logistics_officer'))
                <a href="{{ route('staff.rdc.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('staff.rdc.dashboard') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Dashboard
                </a>
                @endif
                <a href="{{ route('logistics.routes.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('logistics.routes.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Delivery Routes
                </a>
                <a href="{{ route('logistics.vehicles.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('logistics.vehicles.*') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Vehicles
                </a>
            @endif

            <!-- Driver Links -->
            @if($user->hasRole('driver'))
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest px-2 mb-2">Field Operations</div>
                <a href="{{ route('driver.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('driver.dashboard') ? 'bg-slate-800 text-blue-400' : '' }}">
                    My Manifest
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('profile.edit') ? 'bg-slate-800 text-blue-400' : '' }}">
                    Profile Settings
                </a>
            @endif
        </nav>

        <!-- User Info & Logout -->
        <div class="p-4 bg-slate-950 border-t border-slate-800">
            <div class="flex items-center px-2 py-2 mb-4">
                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg mr-3 shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ ucfirst($user->roles->first()?->name ?? 'Staff') }}</p>
                </div>
            </div>
            <form action="{{ route('staff.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-slate-800 hover:bg-red-900/40 text-slate-300 hover:text-red-400 font-medium py-2 rounded-lg transition border border-slate-700 hover:border-red-900/50">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 flex flex-col min-h-screen">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-gray-200 sticky top-0 z-10 flex items-center justify-between px-8 shadow-sm">
            <h1 class="text-xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">@yield('title')</h1>
            
            <div class="flex items-center space-x-6">
                <!-- Notifications -->
                <div class="relative group">
                    <button class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-full transition relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 h-5 w-5 bg-red-500 text-white border-2 border-white text-[10px] font-bold rounded-full flex items-center justify-center animate-pulse">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </button>
                </div>

                <div class="h-10 w-10 rounded-lg bg-slate-100 flex items-center justify-center border border-gray-200 overflow-hidden ring-2 ring-transparent hover:ring-blue-100 transition">
                    <span class="text-slate-600 font-bold tracking-tighter">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-8 mt-6 space-y-3">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded shadow-sm flex items-center justify-between" role="alert">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded shadow-sm flex items-center justify-between" role="alert">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-600 transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            @endif
            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded shadow-sm flex items-center justify-between" role="alert">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span class="font-medium text-sm">{{ session('warning') }}</span>
                    </div>
                    <button @click="show = false" class="text-amber-400 hover:text-amber-600 transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            @endif
        </div>

        <!-- Content -->
        <section class="p-8 pb-20">
            @yield('content')
        </section>
    </main>
</div>

</body>
</html>
