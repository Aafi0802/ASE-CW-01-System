{{-- resources/views/staff/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Regional Distribution Centre Orders')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-wrap md:flex-nowrap items-end gap-4 shadow-lg shadow-gray-50/50">
        <form action="{{ route('staff.orders.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Ref / Client</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="#ORD-000 or Name..." class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
            </div>
            <div>
                <label for="status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Stage</label>
                <select name="status" id="status" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
                    <option value="">All Regions Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Intake</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed Processing</option>
                    <option value="dispatched" {{ request('status') == 'dispatched' ? 'selected' : '' }}>Out for Delivery</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Completed Handover</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Voided / Refused</option>
                </select>
            </div>
            <div>
                <label for="date_from" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Intake From</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-10 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-lg shadow-slate-100 ring-2 ring-slate-900">Execute Query</button>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Order Reference</th>
                        <th class="px-8 py-5">Outlet Client</th>
                        <th class="px-8 py-5">Items / SKUs</th>
                        <th class="px-8 py-5 text-right">Invoice Total (LKR)</th>
                        <th class="px-8 py-5 text-center">Processing stage</th>
                        <th class="px-8 py-5">Timestamp</th>
                        <th class="px-8 py-5 text-right font-mono">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50 transition border-l-4 border-transparent hover:border-blue-500">
                        <td class="px-8 py-5 font-mono font-bold text-slate-800 tracking-tighter">#{{ $order->order_number }}</td>
                        <td class="px-8 py-5">
                            <p class="font-bold text-slate-900 leading-none">{{ $order->user->name }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold">{{ $order->rdcCenter->name }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-black uppercase ring-1 ring-blue-100 tracking-widest">
                                {{ $order->order_items_count }} SKU'S
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right font-black text-slate-900">
                            {{ number_format($order->total_amount, 2) }}
                        </td>
                        <td class="px-8 py-5 text-center">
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
                            <span class="px-2.5 py-1 rounded text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-wide">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-slate-500 font-medium">
                            {{ $order->created_at->format('d M H:i') }}
                        </td>
                        <td class="px-8 py-5 font-mono">
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('staff.orders.show', $order) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" title="View Dossier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                @can('confirm', $order)
                                <form action="{{ route('staff.orders.confirm', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors border border-transparent hover:border-emerald-100" title="Commit Order">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </form>
                                @endcan

                                @can('cancel', $order)
                                <form action="{{ route('staff.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Refuse intake for this order?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors border border-transparent hover:border-rose-100" title="Void Order">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="7" class="px-8 py-20 text-center text-slate-400 italic font-medium bg-gray-50/20">No orders found matching the filter criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
