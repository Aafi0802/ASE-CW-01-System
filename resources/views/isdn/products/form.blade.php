@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">SKU</label>
        <input name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $category)
                @if($category->parent_id === null)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? null) == $category->id)>
                        {{ $category->name }}
                    </option>
                    @foreach($category->children as $child)
                        <option value="{{ $child->id }}" @selected(old('category_id', $product->category_id ?? null) == $child->id)>
                            &nbsp;&nbsp;&mdash; {{ $child->name }}
                        </option>
                    @endforeach
                @endif
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Price</label>
        <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="col-md-9">
        <label class="form-label">Image URL</label>
        <input name="image" class="form-control" value="{{ old('image', $product->image ?? '') }}" placeholder="https://example.com/image.jpg">
    </div>
    <div class="col-md-3">
        <label class="form-label">Promo price</label>
        <input name="promo_price" type="number" step="0.01" class="form-control" value="{{ old('promo_price', $product->promo_price ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Promo starts</label>
        <input name="promo_starts_at" type="datetime-local" class="form-control" value="{{ old('promo_starts_at', optional($product->promo_starts_at ?? null)->format('Y-m-d\\TH:i')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Promo ends</label>
        <input name="promo_ends_at" type="datetime-local" class="form-control" value="{{ old('promo_ends_at', optional($product->promo_ends_at ?? null)->format('Y-m-d\\TH:i')) }}">
    </div>

    <div class="col-md-3">
        <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">{{ $submitLabel }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Cancel</a>
</div>

