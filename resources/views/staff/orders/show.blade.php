{{-- resources/views/staff/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', "Order Dossier #{$order->order_number}")

@section('content')
<div class="space-y-8">
    <!-- Header Summary -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <div class="flex items-center">
            <div class="h-16 w-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mr-6 shadow-sm border border-blue-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <div class="flex items-center space-x-3">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tighter">ORDER #{{ $order->order_number }}</h2>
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
                    <span class="px-3 py-1 rounded-full text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-widest ring-1 ring-slate-100">
                        {{ $order->status }}
                    </span>
                </div>
                <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase tracking-widest border-l-2 border-slate-200 pl-3">Initial Intake: {{ $order->created_at->format('d M Y H:i:s') }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            @can('confirm', $order)
            <form action="{{ route('staff.orders.confirm', $order) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-blue-600 text-white font-black rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-100 text-xs uppercase tracking-widest">Confirm Processing</button>
            </form>
            @endcan

            @can('cancel', $order)
            <form action="{{ route('staff.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Refuse this order?')">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-white border-2 border-rose-100 text-rose-600 font-black rounded-lg hover:bg-rose-50 transition text-xs uppercase tracking-widest">Void Order</button>
            </form>
            @endcan

            @can('generateInvoice', $order)
            <form action="{{ route('staff.orders.invoice', $order) }}" method="POST">
                @csrf
                <button type="submit" class="h-12 px-8 bg-emerald-600 text-white font-black rounded-lg hover:bg-emerald-700 transition shadow-lg shadow-emerald-100 text-xs uppercase tracking-widest">Generate Financial Invoice</button>
            </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Customer & Order Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Items Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Line Item Detail</h3>
                    <span class="text-[10px] font-black bg-blue-100 text-blue-700 px-2 py-0.5 rounded tracking-tighter">{{ count($order->orderItems) }} SKU'S INCLUDED</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                                <th class="px-8 py-5">Product SKU</th>
                                <th class="px-8 py-5">Managed product</th>
                                <th class="px-8 py-5 text-center">Qty Request</th>
                                <th class="px-8 py-5 text-right">Unit Price</th>
                                <th class="px-8 py-5 text-right font-mono">Row Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                            @foreach($order->orderItems as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-5 font-mono text-xs text-slate-400 font-bold uppercase tracking-tighter">{{ $item->product->sku }}</td>
                                <td class="px-8 py-5 font-bold text-slate-900 border-l border-slate-50 pl-8">{{ $item->product->name }}</td>
                                <td class="px-8 py-5 text-center font-black text-blue-600 bg-blue-50/20">{{ $item->quantity }}</td>
                                <td class="px-8 py-5 text-right font-medium text-slate-500">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-8 py-5 text-right font-bold text-slate-900 bg-slate-50/30">LKR {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50 border-t-2 border-slate-900 text-slate-900 font-black">
                                <td colspan="4" class="px-8 py-5 text-right uppercase tracking-widest text-xs">Gross Order Value</td>
                                <td class="px-8 py-5 text-right text-lg tracking-tighter border-l border-slate-200">LKR {{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Logistics Performance -->
            @if($order->delivery)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-900 flex items-center justify-between text-white">
                    <h3 class="font-bold uppercase text-[10px] tracking-widest">Logistics Dossier</h3>
                    <span class="px-2 py-0.5 rounded bg-white/20 text-white text-[10px] uppercase font-black tracking-tighter">{{ $order->delivery->status }}</span>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8 text-[13px]">
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                           <span class="text-slate-500 font-bold uppercase text-[10px] tracking-wider">Driver Handler</span>
                           <span class="font-bold text-slate-900 uppercase tracking-tighter">{{ $order->delivery->deliveryRoute->driver->name ?? 'NOT ASSIGNED' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                           <span class="text-slate-500 font-bold uppercase text-[10px] tracking-wider">Vehicle ID</span>
                           <span class="font-bold text-slate-900 uppercase tracking-tighter font-mono">{{ $order->delivery->deliveryRoute->vehicle->plate_number ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-50 pb-2">
                           <span class="text-slate-500 font-bold uppercase text-[10px] tracking-wider">Stop #</span>
                           <span class="font-bold text-blue-600 bg-blue-50 px-2 rounded">{{ $order->delivery->stop_sequence }} / 20</span>
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center p-6 bg-slate-50 border border-slate-200 rounded-xl relative overflow-hidden group">
                        <svg class="h-10 w-10 text-slate-300 group-hover:scale-110 transition duration-500 mb-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">GPS INTEGRATION</p>
                        <p class="text-[11px] font-mono text-slate-500 mt-1">{{ $order->delivery->gps_lat ?: '0.00' }}, {{ $order->delivery->gps_lng ?: '0.00' }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Billing & Customer Metadata -->
        <div class="space-y-8">
            <!-- Client Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden ring-1 ring-slate-100 p-8 space-y-6">
                 <h3 class="text-[10px] font-black text-slate-800 uppercase tracking-widest border-b border-slate-100 pb-3 flex items-center">
                    <svg class="h-4 w-4 mr-2 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    Client Portfolio
                 </h3>
                 <div class="flex items-center">
                    <div class="h-12 w-12 rounded-full bg-slate-100 border-2 border-white shadow-sm flex items-center justify-center text-slate-700 font-black text-lg mr-4">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                    <div>
                        <p class="font-black text-slate-900 leading-tight uppercase tracking-tighter">{{ $order->user->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $order->user->email }}</p>
                    </div>
                 </div>
                 <div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-slate-200 pb-2 mb-3">Delivery Destination</p>
                    <p class="text-xs font-bold text-slate-700 leading-relaxed">{{ $order->delivery_address }}</p>
                    <p class="text-[10px] font-black text-blue-600 mt-4 uppercase border-t border-slate-200 pt-3">{{ $order->rdcCenter->name }} Region-wide</p>
                 </div>
            </div>

            <!-- Billing State -->
            @if($order->invoice)
            <div class="bg-slate-900 rounded-2xl shadow-xl shadow-slate-100 overflow-hidden text-white p-8 group cursor-default">
                 <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-slate-500">Invoice ID</p>
                        <p class="text-xl font-black text-white mt-1 font-mono tracking-tighter">{{ $order->invoice->invoice_number }}</p>
                    </div>
                    @php
                        $invColors = [
                            'pending' => 'bg-amber-500/20 text-amber-500 border-amber-500/30',
                            'paid'    => 'bg-emerald-500/20 text-emerald-500 border-emerald-500/30',
                            'overdue' => 'bg-rose-500/20 text-rose-500 border-rose-500/30',
                        ];
                        $invColor = $invColors[$order->invoice->status] ?? $invColors['pending'];
                    @endphp
                    <span class="px-2 py-1 rounded text-[10px] uppercase font-black border {{ $invColor }} tracking-widest shadow-lg">{{ $order->invoice->status }}</span>
                 </div>
                 
                 <div class="space-y-4">
                    <div class="flex justify-between items-baseline">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">Gross Total</span>
                        <span class="text-sm font-bold opacity-60">LKR {{ number_format($order->invoice->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-baseline">
                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-500">Amount Settled</span>
                        <span class="text-sm font-black text-emerald-400">- LKR {{ number_format($order->invoice->amount_paid, 2) }}</span>
                    </div>
                    <div class="border-t border-white/5 pt-4 flex justify-between items-center group-hover:scale-[1.02] transition">
                        <span class="text-xs font-black uppercase tracking-widest text-amber-500">Outstanding</span>
                        <span class="text-xl font-black text-white shadow-sm">LKR {{ number_format($order->invoice->total_amount - $order->invoice->amount_paid, 2) }}</span>
                    </div>
                 </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
