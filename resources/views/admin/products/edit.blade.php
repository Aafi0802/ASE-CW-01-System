{{-- resources/views/admin/products/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Editing Product')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 bg-blue-50/30 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $product->name }}</h2>
                <p class="text-sm text-blue-600 font-mono mt-0.5 tracking-tighter">{{ $product->sku }}</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="p-2 text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" class="p-8 space-y-8">
            @csrf @method('PUT')
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Product Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="w-full h-11 border border-slate-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition shadow-sm" required>
                        @error('name')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="category_id" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Primary Category</label>
                        <select name="category_id" id="category_id" class="w-full h-11 border border-slate-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition shadow-sm" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="sku" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" class="w-full h-11 border border-slate-200 rounded-lg px-4 font-mono text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition bg-slate-50/50 shadow-inner" required>
                        @error('sku')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="barcode" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Barcode</label>
                        <input type="text" name="barcode" id="barcode" value="{{ old('barcode', $product->barcode) }}" class="w-full h-11 border border-slate-200 rounded-lg px-4 font-mono text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition shadow-sm">
                        @error('barcode')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 bg-slate-50 rounded-xl border border-slate-200 shadow-sm ring-1 ring-slate-100">
                    <div>
                        <label for="cost_price" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Cost Price (LKR)</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" step="0.01" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full h-11 border border-slate-300 rounded-lg px-4 focus:ring-2 focus:ring-amber-100 focus:border-amber-400 outline-none transition bg-white" required>
                        </div>
                        @error('cost_price')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="unit_price" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Retail Price (LKR)</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" step="0.01" name="unit_price" id="unit_price" value="{{ old('unit_price', $product->unit_price) }}" class="w-full h-11 border border-slate-300 rounded-lg px-4 focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 outline-none transition bg-white" required>
                        </div>
                        @error('unit_price')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="unit_of_measure" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">UoM</label>
                        <select name="unit_of_measure" id="unit_of_measure" class="w-full h-11 border border-slate-300 rounded-lg px-4 focus:ring-2 focus:ring-gray-100 focus:border-gray-400 outline-none transition bg-white" required>
                            <option value="each" {{ old('unit_of_measure', $product->unit_of_measure) == 'each' ? 'selected' : '' }}>Each</option>
                            <option value="carton" {{ old('unit_of_measure', $product->unit_of_measure) == 'carton' ? 'selected' : '' }}>Carton</option>
                            <option value="kg" {{ old('unit_of_measure', $product->unit_of_measure) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="litre" {{ old('unit_of_measure', $product->unit_of_measure) == 'litre' ? 'selected' : '' }}>Litre (l)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="weight_kg" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Weight per Unit (kg)</label>
                        <input type="number" step="0.001" name="weight_kg" id="weight_kg" value="{{ old('weight_kg', $product->weight_kg) }}" class="w-full h-11 border border-slate-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition shadow-sm">
                    </div>
                    <div class="flex items-end pb-2">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ms-3 text-sm font-bold text-gray-700 uppercase tracking-widest">Active Status</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Description</label>
                    <textarea name="description" id="description" rows="4" class="w-full border border-slate-200 rounded-lg p-4 focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition shadow-sm">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <div class="pt-10 flex justify-end space-x-3 border-t border-slate-100">
                <a href="{{ route('admin.products.index') }}" class="px-8 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition">Discard Changes</a>
                <button type="submit" class="px-12 py-3 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-xl shadow-slate-200 ring-2 ring-slate-900">Update Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
