@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Management: Categories</h1>
            <div class="text-muted small">Organize your products with parent and subcategories</div>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Add New Category</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-hover align-middle">
                    <thead class="bg-light">
                    <tr>
                        <th style="width: 60px;">Image</th>
                        <th>Name</th>
                        <th>Parent Category</th>
                        <th>Subcategories</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                @if($category->image)
                                    <img src="{{ $category->image }}" alt="" style="width: 40px; height: 40px; object-fit: cover;" class="rounded">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-folder"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $category->name }}</div>
                                <div class="text-muted small">{{ Str::limit($category->description, 50) }}</div>
                            </td>
                            <td>
                                @if($category->parent)
                                    <span class="badge bg-info bg-opacity-10 text-info">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted small">Top-level</span>
                                @endif
                            </td>
                            <td>
                                @if($category->parent_id === null)
                                    <span class="badge bg-secondary">{{ $category->children->count() }} Sub</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary px-3">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Note: Deleting will fail if subcategories exist. Proceed?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
