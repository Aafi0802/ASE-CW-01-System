{{-- resources/views/staff/rdc/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Distribution Centre Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Regional KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center shadow-lg shadow-gray-50/50">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Today's Orders</p>
                <p class="text-2xl font-black text-gray-900">{{ number_format($todayOrders) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center shadow-lg shadow-gray-50/50">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-lg mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Backlog / Pending</p>
                <p class="text-2xl font-black text-gray-900">{{ number_format($pendingOrders) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center shadow-lg shadow-gray-50/50">
            <div class="p-3 bg-rose-50 text-rose-600 rounded-lg mr-4 @if($lowStock->count() > 0) animate-pulse @endif">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Low Stock Items</p>
                <p class="text-2xl font-black text-gray-900 text-rose-600">{{ $lowStock->count() }}</p>
            </div>
        </div>

        <div class="bg-blue-600 p-6 rounded-xl shadow-sm flex items-center shadow-xl shadow-blue-100 text-white group cursor-default">
            <div class="p-3 bg-white/20 rounded-lg mr-4 group-hover:scale-110 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-80">Active Routes</p>
                <p class="text-2xl font-black leading-tight">{{ $activeRoutes->count() }} Dispatch</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Regional Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="font-bold text-gray-900 border-l-4 border-blue-600 pl-3">Intake / Processing Queue</h2>
                <a href="{{ route('staff.orders.index') }}" class="text-xs font-bold text-blue-600 uppercase hover:underline">Full Backlog</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                            <th class="px-6 py-4"># Order</th>
                            <th class="px-6 py-4">Outlet Client</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition border-l-4 border-transparent hover:border-blue-500">
                            <td class="px-6 py-4 font-mono font-bold text-slate-700">#{{ $order->order_number }}</td>
                            <td class="px-6 py-4 font-medium">{{ $order->user->name }}</td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $statusColors = [
                                        'pending'    => 'bg-gray-100 text-gray-700',
                                        'confirmed'  => 'bg-blue-100 text-blue-700',
                                        'dispatched' => 'bg-orange-100 text-orange-700',
                                        'delivered'  => 'bg-green-100 text-green-700',
                                        'cancelled'  => 'bg-red-100 text-red-700',
                                    ];
                                    $color = $statusColors[$order->status] ?? 'bg-slate-100 text-slate-700';
                                @endphp
                                <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold {{ $color }} border border-transparent shadow-sm">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $order->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">No active orders found for this region.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Watchlist -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-rose-50/30 flex items-center justify-between">
                <h2 class="font-bold text-rose-800 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M3 12v3c0 1.1.9 2 2 2h10a2 2 0 002-2v-3a2 2 0 00-2-2H5a2 2 0 00-2 2zm2-1h10a3 3 0 013 3v3a3 3 0 01-3 3H5a3 3 0 01-3-3v-3a3 3 0 013-3z"></path></svg>
                    Critical Low Stock
                </h2>
                <span class="text-[10px] font-black bg-rose-100 text-rose-700 px-2 py-0.5 rounded uppercase tracking-tighter">Replenishment Needed</span>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($lowStock as $item)
                <div class="p-5 flex items-center justify-between hover:bg-rose-50/50 transition cursor-default group">
                    <div>
                        <p class="text-sm font-bold text-slate-900 group-hover:text-rose-700 transition">{{ $item->product->name }}</p>
                        <p class="text-[10px] font-mono text-slate-500 mt-0.5 border-l border-slate-300 pl-2">SKU: {{ $item->product->sku }}</p>
                    </div>
                    <div class="flex items-center space-x-6">
                        <div class="text-right">
                            <p class="text-xs font-bold text-slate-900">{{ number_format($item->quantity_available) }} <span class="text-[10px] font-normal text-slate-400">UNITS</span></p>
                            <p class="text-[10px] text-slate-400 font-bold tracking-tighter uppercase">Available</p>
                        </div>
                        <div class="text-right border-l border-slate-100 pl-4">
                            <p class="text-xs font-bold text-rose-600">{{ number_format($item->reorder_level) }}</p>
                            <p class="text-[10px] text-slate-400 font-bold tracking-tighter uppercase">Min Limit</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center text-slate-400 italic bg-gray-50/50">
                    <p class="font-bold text-emerald-600 mb-1 leading-relaxed">System Healthy</p>
                    <p class="text-xs">All regional inventory levels are currently above reorder thresholds.</p>
                </div>
                @endforelse
            </div>
            <div class="p-4 bg-gray-50/50 border-t border-gray-100">
                <a href="{{ route('staff.inventory.index', ['low_stock' => 1]) }}" class="w-full h-10 bg-white border border-gray-200 text-gray-700 font-bold text-xs rounded-lg hover:bg-blue-600 hover:text-white hover:border-blue-600 transition flex items-center justify-center uppercase tracking-widest shadow-sm">Audit Warehouse Stock</a>
            </div>
        </div>
    </div>
</div>
@endsection
