@extends('layouts.isdn')

@section('content')
    <div class="mb-4">
        <h1 class="h4 mb-1">{{ isset($category) ? 'Edit Category' : 'Create New Category' }}</h1>
        <div class="text-muted small">Configure global product categories for the marketplace</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}" method="POST">
                        @csrf
                        @if(isset($category)) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $category->name ?? '') }}" placeholder="e.g. Refreshments" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Select Parent Category</label>
                                <select name="parent_id" class="form-select rounded-3 shadow-none">
                                    <option value="">-- No Parent (Top Level) --</option>
                                    @foreach($parents as $parent)
                                        <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id ?? '') == $parent->id)>
                                            {{ $parent->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Description (Optional)</label>
                                <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold">Category Image URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-link text-muted"></i></span>
                                    <input type="text" name="image" class="form-control border-start-0 rounded-end-3" value="{{ old('image', $category->image ?? '') }}" placeholder="https://unsplash.com/your-image.jpg">
                                </div>
                                <div class="form-text mt-1 small">Link directly to a public image (Unsplash, CDN, etc.).</div>
                            </div>

                            <div class="col-12 border-top pt-4">
                                <button class="btn btn-primary rounded-pill px-5 shadow-sm fw-bold">
                                    {{ isset($category) ? 'Update Category' : 'Create Category' }}
                                </button>
                                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Discard Changes</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if(isset($category) && $category->image)
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 100px;">
                    <div class="card-header bg-dark text-white fw-bold border-0 py-3">Preview Image</div>
                    <img src="{{ $category->image }}" class="card-img-bottom w-100" style="height: 250px; object-fit: cover;" alt="Preview">
                </div>
            </div>
        @endif
    </div>
@endsection
