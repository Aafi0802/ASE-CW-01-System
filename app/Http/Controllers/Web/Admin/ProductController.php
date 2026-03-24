<?php // app/Http/Controllers/Web/Admin/ProductController.php
namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where(fn($q) => $q->where('name', 'like', "%{$request->search}%")
                                      ->orWhere('sku',  'like', "%{$request->search}%"));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', (bool)$request->is_active);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        // Get categories with no children (leaf nodes)
        $categories = Category::whereDoesntHave('children')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Product::class);
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'sku'              => 'required|unique:products|max:100',
            'barcode'          => 'nullable|unique:products|max:50',
            'category_id'      => 'required|exists:categories,id',
            'unit_price'       => 'required|numeric|min:0',
            'cost_price'       => 'required|numeric|min:0',
            'unit_of_measure'  => 'required|in:each,carton,kg,litre',
            'weight_kg'        => 'nullable|numeric|min:0',
            'description'      => 'nullable|string',
            'is_active'        => 'boolean',
        ]);

        $data = $validated;
        $data['price'] = $validated['unit_price'];
        unset($data['unit_price']);

        $product = Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Product {$product->sku} created successfully.");
    }

    public function edit(Product $product): View
    {
        $categories = Category::whereDoesntHave('children')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'sku'              => ['required', 'max:100', Rule::unique('products')->ignore($product->id)],
            'barcode'          => ['nullable', 'max:50',  Rule::unique('products')->ignore($product->id)],
            'category_id'      => 'required|exists:categories,id',
            'unit_price'       => 'required|numeric|min:0',
            'cost_price'       => 'required|numeric|min:0',
            'unit_of_measure'  => 'required|in:each,carton,kg,litre',
            'weight_kg'        => 'nullable|numeric|min:0',
            'description'      => 'nullable|string',
            'is_active'        => 'boolean',
        ]);

        $data = $validated;
        $data['price'] = $validated['unit_price'];
        unset($data['unit_price']);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Product {$product->sku} updated successfully.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', "Product deleted successfully.");
    }
}
