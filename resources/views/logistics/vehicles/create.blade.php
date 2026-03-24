{{-- resources/views/logistics/vehicles/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Fleet Asset Registration')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 bg-slate-50/50 flex justify-between items-center group">
            <div>
                 <h2 class="text-xl font-black text-slate-900 uppercase tracking-tighter leading-none">Regional Fleet Onboarding</h2>
                 <p class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-widest border-l border-blue-600 pl-3">Registering a new logistics coordination asset.</p>
            </div>
            <a href="{{ route('logistics.vehicles.index') }}" class="p-2 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6 border-b border-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        </div>

        <form action="{{ route('logistics.vehicles.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="plate_number" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Fleet Plate ID</label>
                    <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number') }}" placeholder="WP XXX-XXXX" 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black tracking-widest uppercase" required autofocus>
                    @error('plate_number')<span class="text-[10px] font-bold text-rose-600 uppercase tracking-tighter mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="model" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Asset Identifier (Model)</label>
                    <input type="text" name="model" id="model" value="{{ old('model') }}" placeholder="TATA Ace, Isuzu Elf..." 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-bold" required>
                    @error('model')<span class="text-[10px] font-bold text-rose-600 uppercase tracking-tighter mt-1">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="capacity_kg" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Payload Capacity (KG)</label>
                    <input type="number" step="0.01" name="capacity_kg" id="capacity_kg" value="{{ old('capacity_kg') }}" 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black text-lg" required>
                    @error('capacity_kg')<span class="text-[10px] font-bold text-rose-600 uppercase tracking-tighter mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                   <label for="fuel_type" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Drive System (Engine)</label>
                   <select name="fuel_type" id="fuel_type" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black uppercase tracking-tight" required>
                        <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>DIESEL ENGINE</option>
                        <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>PETROL ENGINE</option>
                        <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>ELECTRICAL (EV)</option>
                   </select>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex justify-end">
                 <button type="submit" class="h-14 px-12 bg-slate-900 text-white font-black rounded-xl hover:bg-slate-800 transition shadow-2xl shadow-slate-200 uppercase text-xs tracking-widest ring-4 ring-slate-900/10">Register Regional Asset</button>
            </div>
        </form>
    </div>
</div>
@endsection
