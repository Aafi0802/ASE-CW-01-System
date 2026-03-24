{{-- resources/views/logistics/routes/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Fleet Orchestration: New Manifest')

@section('content')
<div class="max-w-5xl mx-auto">
    <form action="{{ route('logistics.routes.store') }}" method="POST" class="space-y-8">
        @csrf
        
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-8 bg-slate-900 text-white flex justify-between items-center group">
                <div>
                     <h2 class="text-xl font-black uppercase tracking-widest leading-none">Manifest Construction</h2>
                     <p class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-widest border-l border-blue-600 pl-3">Matching Handlers with Active Regional Intake.</p>
                </div>
                <div class="h-10 w-10 bg-white/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                </div>
            </div>

            <div class="p-8 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <label for="driver_id" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Logistics Officer (Handler)</label>
                        <select name="driver_id" id="driver_id" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-bold" required>
                            <option value="">Select Handler</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="vehicle_id" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Fleet Asset (Vehicle)</label>
                        <select name="vehicle_id" id="vehicle_id" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-bold" required>
                            <option value="">Select Asset</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} ({{ $vehicle->model }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="scheduled_date" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Engagement Date</label>
                        <input type="date" name="scheduled_date" id="scheduled_date" value="{{ now()->toDateString() }}" class="w-full h-12 border-2 border-slate-200 rounded-xl px-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition font-black text-sm" required>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-black text-slate-800 uppercase text-[11px] tracking-widest border-b-2 border-slate-900 pb-3 flex items-center">
                        <svg class="h-4 w-4 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path></svg>
                        Queue Selection (Confirmed Regional Orders)
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($orders as $order)
                        <label class="block p-4 bg-slate-50 border-2 border-slate-200 rounded-2xl hover:bg-white hover:border-blue-400 transition cursor-pointer relative group overflow-hidden">
                            <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="sr-only peer">
                            <div class="absolute inset-0 bg-blue-600 opacity-0 peer-checked:opacity-5 transition group-hover:scale-105 duration-500"></div>
                            <div class="flex items-center justify-between relative z-10">
                                <div class="flex items-center">
                                    <div class="h-5 w-5 border-2 border-slate-300 rounded peer-checked:bg-blue-600 peer-checked:border-blue-600 transition flex items-center justify-center mr-3 ring-4 ring-transparent peer-checked:ring-blue-100">
                                         <svg class="h-3 w-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-slate-800 uppercase tracking-tighter">#{{ $order->order_number }}</p>
                                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">{{ $order->user->name }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[9px] font-black bg-blue-100 text-blue-700 px-2 py-0.5 rounded tracking-tighter">{{ count($order->orderItems) }} SKU'S</span>
                                    <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase">{{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </label>
                        @empty
                        <div class="col-span-2 p-12 text-center text-slate-400 italic bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl">
                            <p class="font-bold text-slate-600 mb-2">Insufficient Active Backlog</p>
                            <p class="text-xs">No confirmed orders are currently available for regional routing. Please process pending orders first.</p>
                        </div>
                        @endforelse
                    </div>
                    @error('order_ids')<p class="text-xs font-bold text-rose-600 uppercase tracking-widest mt-2">!!! Attention Required: {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="p-8 border-t border-slate-100 flex justify-end bg-slate-50/30">
                 <button type="submit" class="h-14 px-12 bg-slate-900 text-white font-black rounded-xl hover:bg-slate-800 transition shadow-2xl shadow-slate-200 uppercase text-xs tracking-widest ring-4 ring-slate-900/10">Commit Fleet Orchestration</button>
            </div>
        </div>
    </form>
</div>
@endsection
