{{-- resources/views/staff/transfers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Draft Stock Transfer Request')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ 
    items: [{ product_id: '', quantity_requested: '', name: '' }],
    products: {{ $products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'sku' => $p->sku])->toJson() }},
    addItem() { this.items.push({ product_id: '', quantity_requested: '', name: '' }) },
    removeItem(index) { this.items.splice(index, 1) }
}">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 bg-slate-50/50 flex justify-between items-center text-slate-800">
            <div>
                 <h2 class="text-xl font-black text-slate-900 uppercase tracking-tighter">Coordination Request</h2>
                 <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Requesting stock from another Distribution Centre.</p>
            </div>
            <a href="{{ route('staff.transfers.index') }}" class="p-2 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        </div>

        <form action="{{ route('staff.transfers.store') }}" method="POST" class="p-8 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="to_rdc_id" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Request From Source (RDC)</label>
                    <select name="to_rdc_id" id="to_rdc_id" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition font-bold" required>
                        <option value="">Select Target Region</option>
                        @foreach($rdcCenters as $rdc)
                            <option value="{{ $rdc->id }}" {{ old('to_rdc_id') == $rdc->id ? 'selected' : '' }}>{{ $rdc->name }} ({{ $rdc->province }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                   <label for="notes" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Audit Narrative / Rationale</label>
                   <input type="text" name="notes" id="notes" placeholder="Low stock emergency, local event, etc..." value="{{ old('notes') }}" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-slate-50 focus:border-slate-300 outline-none transition text-sm">
                </div>
            </div>

            <!-- Interactive Items List -->
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3">
                    <h3 class="font-black text-slate-800 uppercase text-[11px] tracking-widest">Asset Line Items</h3>
                    <button type="button" @click="addItem()" class="h-8 px-4 bg-slate-100 text-slate-700 font-black rounded-lg hover:bg-slate-200 transition text-[10px] uppercase tracking-widest">+ Add Managed product</button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-start space-x-3 bg-slate-50 p-4 rounded-xl border border-slate-200 shadow-sm relative group">
                            <div class="flex-1">
                                <label class="block text-[9px] font-bold text-slate-400 uppercase mb-1">Managed product SKU</label>
                                <select :name="`items[${index}][product_id]`" class="w-full h-11 border-2 border-white rounded-lg px-3 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 outline-none transition font-bold text-sm" required>
                                    <option value="">Select Asset</option>
                                    <template x-for="prod in products" :key="prod.id">
                                        <option :value="prod.id" x-text="`${prod.name} (${prod.sku})`"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="w-32">
                                <label class="block text-[9px] font-bold text-slate-400 uppercase mb-1">Count Request</label>
                                <input type="number" :name="`items[${index}][quantity_requested]`" min="1" class="w-full h-11 border-2 border-white rounded-lg px-3 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 outline-none transition font-black text-center" required>
                            </div>
                            <div class="pt-6">
                                <button type="button" @click="removeItem(index)" class="p-2 text-rose-400 hover:text-rose-600 transition" x-show="items.length > 1">
                                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex justify-end">
                 <button type="submit" class="h-14 px-12 bg-slate-900 text-white font-black rounded-xl hover:bg-slate-800 transition shadow-2xl shadow-slate-200 uppercase text-xs tracking-widest ring-2 ring-slate-900">Finalise Transfer Request</button>
            </div>
        </form>
    </div>
</div>
@endsection
