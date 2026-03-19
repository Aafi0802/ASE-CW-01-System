@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Products</h1>
        @if(auth()->user()?->role?->slug === 'admin')
            <a class="btn btn-primary btn-sm" href="{{ route('products.create') }}">Add product</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th style="width: 50px;"></th>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Category Hierarchy</th>
                        <th class="text-end">Price</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border">
                                @else
                                    <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-image text-muted small"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                                @if($product->category->parent)
                                    <span class="text-muted small">{{ $product->category->parent->name }} &gt;</span>
                                @endif
                                <span class="fw-semibold">{{ $product->category->name }}</span>
                            </td>
                            <td class="text-end">{{ number_format($product->price, 2) }}</td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('products.edit', $product) }}">Edit</a>
                                @if(auth()->user()?->role?->slug === 'admin')
                                    <form class="d-inline" method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
@endsection

