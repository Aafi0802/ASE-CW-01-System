{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'System Dashboard')

@section('content')
<div class="space-y-8">
    <!-- KPI Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-blue-50 rounded-lg mr-4 text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Orders This Month</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($salesSummary['total_orders'] ?? 0) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-emerald-50 rounded-lg mr-4 text-emerald-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($salesSummary['total_revenue'] ?? 0, 2) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 bg-rose-50 rounded-lg mr-4 text-rose-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Low Stock Alerts</p>
                <p class="text-2xl font-bold text-gray-900">{{ $lowStockAlerts->count() }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center shadow-lg">
            <div class="p-3 bg-blue-50 rounded-lg mr-4 text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">On-Time %</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($deliveryStats['on_time_percentage'] ?? 0, 1) }}%</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="font-bold text-gray-900">Recent Orders</h2>
                <a href="{{ route('staff.orders.index') }}" class="text-sm text-blue-600 font-medium hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                            <th class="px-6 py-4">Order#</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">RDC</th>
                            <th class="px-6 py-4 text-right">Amount</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-gray-50/50 transition whitespace-nowrap">
                            <td class="px-6 py-4 font-mono font-medium text-slate-700">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">{{ $order->user->name }}</td>
                            <td class="px-6 py-4">{{ $order->rdcCenter->name }}</td>
                            <td class="px-6 py-4 text-right font-medium">LKR {{ number_format($order->total_amount, 2) }}</td>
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
                                <span class="px-2 py-1 rounded-full text-[10px] uppercase font-bold {{ $color }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Summary -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900">RDC Inventory Value</h2>
                </div>
                <div class="p-6 space-y-4">
                    @foreach($inventorySummary['by_rdc'] as $rdc)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                            <span class="text-sm font-medium text-gray-700">{{ $rdc['name'] }}</span>
                        </div>
                        <span class="text-sm font-bold text-gray-900">LKR {{ number_format($rdc['total_value'] / 1000000, 1) }}M</span>
                    </div>
                    @endforeach
                </div>
                <div class="bg-gray-50 p-4 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-500">Total Global Value: <span class="font-bold text-gray-900">LKR {{ number_format($inventorySummary['total_global_value'] / 1000000, 1) }}M</span></p>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900 text-rose-700 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Urgent Replenishment
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($lowStockAlerts as $alert)
                    <div class="p-4 hover:bg-rose-50 transition">
                        <p class="text-sm font-bold text-slate-800 truncate">{{ $alert->product->name }}</p>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs text-slate-500 uppercase tracking-tighter">{{ $alert->rdcCenter->name }}</span>
                            <span class="text-xs font-bold text-rose-600 bg-rose-100 px-2 py-0.5 rounded">{{ $alert->quantity_available }} / {{ $alert->reorder_level }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500 text-sm">No stock alerts found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
