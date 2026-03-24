{{-- resources/views/admin/reports/sales.blade.php --}}
@extends('layouts.app')

@section('title', 'Sales Performance Report')

@section('content')
<div class="space-y-8">
    <!-- Header with Export -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div>
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Financial Overview</h2>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-widest mt-1">Period: {{ request('date_from') }} to {{ request('date_to') }}</p>
        </div>
        <a href="{{ route('admin.reports.export', request()->all()) }}" class="flex items-center justify-center h-11 px-6 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Export to Excel (CSV)
        </a>
    </div>

    <!-- KPI KPI row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-600 p-6 rounded-2xl text-white shadow-xl shadow-blue-200">
            <p class="text-xs font-bold uppercase tracking-widest opacity-80">Total Revenue</p>
            <p class="text-3xl font-extrabold mt-2">LKR {{ number_format($data['total_revenue'], 2) }}</p>
            <p class="text-xs mt-4 flex items-center">
                <span class="bg-white/20 px-2 py-0.5 rounded-full mr-2">↑ 12% vs last month</span>
                <span class="opacity-60 italic">Projected: LKR {{ number_format($data['total_revenue'] * 1.1, 0) }}</span>
            </p>
        </div>
        <div class="bg-indigo-600 p-6 rounded-2xl text-white shadow-xl shadow-indigo-200">
            <p class="text-xs font-bold uppercase tracking-widest opacity-80">Order Volume</p>
            <p class="text-3xl font-extrabold mt-2">{{ number_format($data['total_orders']) }} Transactions</p>
            <p class="text-xs mt-4 opacity-70">Average of {{ number_format($data['total_orders'] / 30, 1) }} orders per day</p>
        </div>
        <div class="bg-slate-900 p-6 rounded-2xl text-white shadow-xl shadow-slate-200">
            <p class="text-xs font-bold uppercase tracking-widest opacity-80">Avg. Basket Value</p>
            <p class="text-3xl font-extrabold mt-2">LKR {{ number_format($data['average_order_value'], 2) }}</p>
            <p class="text-xs mt-4 opacity-70">Calculated across all confirmed orders in period</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Products -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50">
                <div class="w-2 h-6 bg-blue-600 rounded-full mr-3"></div>
                <h3 class="font-bold text-slate-800">Top 10 Selling Products</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4 text-center">Qty Sold</th>
                            <th class="px-6 py-4 text-right">Revenue (LKR)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($data['top_products'] as $product)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800">{{ $product->name }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $product->sku }}</p>
                            </td>
                            <td class="px-6 py-4 text-center font-medium">{{ number_format($product->total_quantity) }}</td>
                            <td class="px-6 py-4 text-right font-bold text-blue-600">LKR {{ number_format($product->revenue, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">Insufficient data for product ranking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Revenue by RDC -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50">
                <div class="w-2 h-6 bg-amber-600 rounded-full mr-3"></div>
                <h3 class="font-bold text-slate-800">Region Contribution</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                            <th class="px-6 py-4">Distribution Center</th>
                            <th class="px-6 py-4 text-center">Orders</th>
                            <th class="px-6 py-4 text-right">Contribution %</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($data['revenue_by_rdc'] as $rdc)
                        <tr class="hover:bg-amber-50/30 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">{{ $rdc['name'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">{{ number_format($rdc['total_orders']) }}</td>
                            <td class="px-6 py-4 text-right pr-12">
                                <div class="flex items-center justify-end">
                                    <span class="font-bold mr-3">{{ number_format($rdc['contribution_percentage'], 1) }}%</span>
                                    <div class="w-24 bg-slate-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-amber-500 h-full" style="width: {{ $rdc['contribution_percentage'] }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
