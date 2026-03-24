{{-- resources/views/logistics/vehicles/edit.blade.php --}}
@extends('layouts.app')

@section('title', "Asset Update: {$vehicle->plate_number}")

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden group">
        <div class="p-8 border-b border-gray-100 bg-slate-50/50 flex justify-between items-center bg-gray-50/50 relative overflow-hidden">
            <div class="h-10 w-10 bg-blue-600/5 group-hover:scale-150 transition duration-1000 rounded-full absolute -top-4 -right-4"></div>
            <div>
                 <h2 class="text-xl font-black text-slate-900 uppercase tracking-tighter leading-none">Vehicle Manifest Update</h2>
                 <p class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-widest border-l border-blue-600 pl-3">Modifying regional asset credentials.</p>
            </div>
            <a href="{{ route('logistics.vehicles.index') }}" class="p-2 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        </div>

        <form action="{{ route('logistics.vehicles.update', $vehicle) }}" method="POST" class="p-8 space-y-6">
            @csrf @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                   <label for="plate_number" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Fleet Plate ID</label>
                   <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black tracking-widest uppercase" required>
                </div>
                <div>
                   <label for="model" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Asset Identifier (Model)</label>
                   <input type="text" name="model" id="model" value="{{ old('model', $vehicle->model) }}" 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-bold" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                   <label for="capacity_kg" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Payload Capacity (KG)</label>
                   <input type="number" step="0.01" name="capacity_kg" id="capacity_kg" value="{{ old('capacity_kg', $vehicle->capacity_kg) }}" 
                        class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black text-lg" required>
                </div>
                <div>
                   <label for="fuel_type" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Drive System (Engine)</label>
                   <select name="fuel_type" id="fuel_type" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black uppercase tracking-tight" required>
                        <option value="diesel" {{ old('fuel_type', $vehicle->fuel_type) == 'diesel' ? 'selected' : '' }}>DIESEL ENGINE</option>
                        <option value="petrol" {{ old('fuel_type', $vehicle->fuel_type) == 'petrol' ? 'selected' : '' }}>PETROL ENGINE</option>
                        <option value="electric" {{ old('fuel_type', $vehicle->fuel_type) == 'electric' ? 'selected' : '' }}>ELECTRICAL (EV)</option>
                   </select>
                </div>
            </div>

            <!-- Fleet Activation Hub -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest">Active Coordination Status</h3>
                    <p class="text-[10px] text-slate-500 mt-1 uppercase">Determine if this vehicle is available for new manifests.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}>
                        <div class="relative w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-[10px] font-black text-slate-700 uppercase tracking-widest">FLEET READY</span>
                    </label>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex justify-end">
                <button type="submit" class="h-14 px-12 bg-slate-900 text-white font-black rounded-xl hover:bg-slate-800 transition shadow-2xl shadow-slate-200 uppercase text-xs tracking-widest ring-4 ring-slate-900/10">Commit Asset Credential Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
