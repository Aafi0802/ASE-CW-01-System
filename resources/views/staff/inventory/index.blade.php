{{-- resources/views/staff/inventory/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Warehouse Inventory Ledger')

@section('content')
<div class="space-y-6" x-data="{ 
    showAdjustModal: false, 
    selectedItem: { id: null, name: '', current: 0 } 
}">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-wrap md:flex-nowrap items-end gap-4 shadow-lg shadow-gray-50/50">
        <form action="{{ route('staff.inventory.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="search" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Ref / Name</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="SKU or Product..." class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
            </div>
            <div class="flex items-end space-x-4">
                <label class="inline-flex items-center cursor-pointer mb-2">
                    <input type="checkbox" name="low_stock" value="1" class="sr-only peer" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()">
                    <div class="relative w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-rose-600"></div>
                    <span class="ms-3 text-[10px] font-black text-slate-500 uppercase tracking-widest">Show Critical Alerts Only</span>
                </label>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-10 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-lg shadow-slate-100 ring-2 ring-slate-900">Execute Audit</button>
            </div>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Managed Product</th>
                        <th class="px-8 py-5">Categorisation</th>
                        <th class="px-8 py-5 text-center">Available Stock</th>
                        <th class="px-8 py-5 text-center">In Transit</th>
                        <th class="px-8 py-5 text-center">Committed</th>
                        <th class="px-8 py-5 text-center">Min Threshold</th>
                        <th class="px-8 py-5 text-right font-mono uppercase tracking-widest text-slate-400">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($inventories as $inv)
                    @php $isLow = $inv->quantity_available <= $inv->reorder_level; @endphp
                    <tr class="hover:bg-slate-50/50 transition border-l-4 border-transparent {{ $isLow ? 'hover:border-rose-500 bg-rose-50/20' : 'hover:border-blue-500' }}">
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-900 leading-none group-hover:text-blue-600 transition">{{ $inv->product->name }}</p>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-mono uppercase font-bold tracking-tighter">SKU: {{ $inv->product->sku }}</p>
                        </td>
                        <td class="px-8 py-6 uppercase font-bold text-[10px] text-slate-500">
                            <span class="bg-slate-100 px-2 py-0.5 rounded tracking-tighter">{{ $inv->product->category->name }}</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 rounded-full font-black text-xs {{ $isLow ? 'bg-rose-100 text-rose-700 ring-2 ring-rose-200 animate-pulse' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 shadow-sm' }}">
                                {{ number_format($inv->quantity_available) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center font-bold text-amber-600">
                            {{ number_format($inv->quantity_in_transit) }}
                        </td>
                        <td class="px-8 py-6 text-center font-bold text-blue-600">
                            {{ number_format($inv->quantity_reserved) }}
                        </td>
                        <td class="px-8 py-6 text-center">
                             <span class="text-[11px] font-black text-slate-400 bg-slate-100/50 px-2 py-0.5 rounded border border-slate-200">{{ number_format($inv->reorder_level) }}</span>
                        </td>
                        <td class="px-8 py-6 font-mono">
                            <div class="flex items-center justify-end space-x-3">
                                @can('adjust', $inv)
                                <button @click="selectedItem = { id: {{ $inv->id }}, name: '{{ addslashes($inv->product->name) }}', current: {{ $inv->quantity_available }} }; showAdjustModal = true" 
                                    class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors border border-transparent hover:border-amber-100" title="Adjust Balance">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </button>
                                @endcan

                                @can('viewMovements', $inv)
                                <a href="{{ route('staff.inventory.movements', $inv) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" title="Historical Trace">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="7" class="px-8 py-20 text-center text-slate-400 italic font-medium bg-gray-50/20">No matching assets found in local warehouse.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inventories->hasPages())
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
            {{ $inventories->links() }}
        </div>
        @endif
    </div>

    <!-- Adjust Stock Modal -->
    <div x-show="showAdjustModal" 
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition pointer-events-auto"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;">
        
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all group scale-100 opacity-100"
            @click.away="showAdjustModal = false">
            <div class="p-8 border-b border-gray-100 bg-amber-50/30">
                <h3 class="text-xl font-extrabold text-slate-900 uppercase tracking-tighter">Manual Stock Override</h3>
                <p class="text-[10px] text-amber-600 font-black uppercase mt-1 tracking-widest">Adjusting: <span x-text="selectedItem.name" class="underline decoration-2"></span></p>
            </div>
            
            <form :action="`/staff/rdc/inventory/${selectedItem.id}/adjust`" method="POST" class="p-8 space-y-6">
                @csrf @method('PATCH')
                <div>
                    <label for="new_quantity" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">New Global Count</label>
                    <div class="flex items-center">
                         <input type="number" name="new_quantity" id="new_quantity" :value="selectedItem.current" required 
                            class="w-full h-12 border-2 border-slate-200 rounded-lg px-4 focus:ring-4 focus:ring-amber-100 focus:border-amber-400 outline-none transition font-black text-lg">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2 italic font-medium">Currently on-hand: <span x-text="selectedItem.current" class="font-bold text-slate-600"></span> units</p>
                </div>
                
                <div>
                    <label for="reason" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Audit Rationale</label>
                    <select name="reason" id="reason" class="w-full h-12 border-2 border-slate-200 rounded-lg px-4 focus:ring-4 focus:ring-amber-50 focus:border-amber-400 outline-none transition text-sm font-bold uppercase tracking-tight" required>
                        <option value="Manual Warehouse Count">Physical Cycle Count</option>
                        <option value="Damaged Goods / Returns">Stock Shrinkage (Damaged)</option>
                        <option value="Expired Inventory Removal">Product Expiry Removal</option>
                        <option value="Correction of Entry Error">Data Entry Correction</option>
                    </select>
                </div>

                <div class="pt-4 flex space-x-3">
                    <button type="button" @click="showAdjustModal = false" class="flex-1 h-12 bg-slate-100 text-slate-700 font-bold rounded-xl hover:bg-slate-200 transition uppercase text-xs tracking-widest">Discard</button>
                    <button type="submit" class="flex-2 px-8 h-12 bg-slate-900 text-white font-black rounded-xl hover:bg-slate-800 transition shadow-xl shadow-slate-200 uppercase text-xs tracking-widest ring-2 ring-slate-900">Authorize Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
