{{-- resources/views/admin/reports/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Market Intelligence & Reports')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Sales Report Card -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-shadow group">
            <div class="h-14 w-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Sales Analytics</h3>
            <p class="text-sm text-slate-500 mb-8">Track revenue, order volumes, and top-performing regions. Filterable by date and RDC.</p>
            
            <form action="{{ route('admin.reports.sales') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="date_from" value="{{ now()->startOfMonth()->toDateString() }}" class="text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition" required>
                    <input type="date" name="date_to" value="{{ now()->toDateString() }}" class="text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition" required>
                </div>
                <select name="rdc_center_id" class="w-full text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition">
                    <option value="">All Regions (Aggregated)</option>
                    @foreach($rdcCenters as $rdc)
                        <option value="{{ $rdc->id }}">{{ $rdc->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full h-11 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Generate Sales Report</button>
            </form>
        </div>

        <!-- Inventory Report Card -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-shadow group">
            <div class="h-14 w-14 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Inventory Ledger</h3>
            <p class="text-sm text-slate-500 mb-8">Snapshot of current stock levels, low-stock alerts, and total asset valuation across regions.</p>
            
            <form action="{{ route('admin.reports.inventory') }}" method="GET" class="space-y-4 pt-14">
                <select name="rdc_center_id" class="w-full text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-amber-100 focus:border-amber-400 transition">
                    <option value="">Full Network Valuation</option>
                    @foreach($rdcCenters as $rdc)
                        <option value="{{ $rdc->id }}">{{ $rdc->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full h-11 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Generate Stock Report</button>
            </form>
        </div>

        <!-- Delivery Performance Card -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-shadow group">
            <div class="h-14 w-14 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-2">Fleet Logistics</h3>
            <p class="text-sm text-slate-500 mb-8">Measure delivery success rates, turnaround times, and driver performance scores.</p>
            
            <form action="{{ route('admin.reports.delivery') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-2 gap-3 pb-7">
                    <input type="date" name="date_from" value="{{ now()->startOfMonth()->toDateString() }}" class="text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 transition" required>
                    <input type="date" name="date_to" value="{{ now()->toDateString() }}" class="text-xs border border-slate-200 rounded-lg p-2 outline-none focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 transition" required>
                </div>
                <button type="submit" class="w-full h-11 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Generate Logistics Report</button>
            </form>
        </div>
    </div>
</div>
@endsection
