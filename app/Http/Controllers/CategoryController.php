<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //Aafir
    public function index()
    {
        $this->authorizeAdmin();
        $categories = Category::with('parent')->orderBy('name')->get();
        return view('isdn.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $parents = Category::whereNull('parent_id')->get();
        return view('isdn.categories.form', compact('parents'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|string',
        ]);

        Category::create($data);
        return redirect()->route('categories.index')->with('status', 'Category created.');
    }

    public function edit(Category $category)
    {
        $this->authorizeAdmin();
        $parents = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('isdn.categories.form', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|string',
        ]);

        $category->update($data);
        return redirect()->route('categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->authorizeAdmin();
        if ($category->products()->count() > 0 || $category->children()->count() > 0) {
            return back()->withErrors(['msg' => 'Cannot delete category that has products or subcategories.']);
        }
        $category->delete();
        return redirect()->route('categories.index')->with('status', 'Category deleted.');
    }

    private function authorizeAdmin()
    {
        if (auth()->user()?->role?->slug !== 'admin') {
            abort(403);
        }
    }
}
