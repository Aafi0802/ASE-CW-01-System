{{-- resources/views/admin/products/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Product Catalogue Management')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-wrap md:flex-nowrap items-end gap-4 shadow-lg shadow-gray-50">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Name or SKU..." class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
            </div>
            <div>
                <label for="category_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Category</label>
                <select name="category_id" id="category_id" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="is_active" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Status</label>
                <select name="is_active" id="is_active" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active Only</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-10 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Apply Filters</button>
            </div>
        </form>
        @can('create', \App\Models\Product::class)
        <div class="flex-shrink-0">
            <a href="{{ route('admin.products.create') }}" class="h-10 px-6 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition flex items-center shadow-lg shadow-blue-100">+ Add Product</a>
        </div>
        @endcan
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-6 py-4">SKU / Identifier</th>
                        <th class="px-6 py-4">Product Name</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4 text-right">Price (LKR)</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 font-mono font-medium text-slate-500 text-xs">{{ $product->sku }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $product->name }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs text-slate-600 bg-slate-100 px-2 py-1 rounded">{{ $product->category->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-medium">
                            <p class="text-xs text-gray-400 line-through">LKR {{ number_format($product->cost_price * 1.2, 2) }}</p>
                            <p class="text-blue-600">LKR {{ number_format($product->unit_price, 2) }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->is_active)
                                <span class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase ring-1 ring-emerald-200">Active</span>
                            @else
                                <span class="px-2 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold uppercase ring-1 ring-slate-200">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end space-x-2">
                                @can('update', $product)
                                <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Product">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @endcan

                                @can('delete', $product)
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      x-data
                                      @submit.prevent="if(confirm('Archive this product?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Delete Product">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">No products matched your search criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-6 py-4 bg-slate-50 border-t border-gray-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
