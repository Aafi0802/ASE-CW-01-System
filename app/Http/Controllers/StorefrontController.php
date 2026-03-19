<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('is_active', true)->get();
        $categories = \App\Models\Category::whereNull('parent_id')->with('children')->get();
        return view('isdn.storefront.index', compact('products', 'categories'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $qty = (int) $request->input('quantity', 1);
        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->effective_price,
                'image' => $product->thumbnail ?? null,
                'quantity' => $qty,
            ];
        }

        session()->put('cart', $cart);
        $cartCount = collect($cart)->sum('quantity');
        
        return response()->json([
            'success' => true, 
            'message' => 'Added to cart!', 
            'cartCount' => $cartCount
        ]);
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('isdn.storefront.cart', compact('cart', 'total'));
    }
    
    public function updateCart(Request $request)
    {
        $action = $request->input('action');
        $id = $request->input('id');
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            if ($action === 'plus') {
                $cart[$id]['quantity']++;
            } elseif ($action === 'minus') {
                $cart[$id]['quantity']--;
                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            } elseif ($action === 'remove') {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }
        
        return redirect()->route('storefront.cart');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('storefront.index')->with('error', 'Your cart is empty.');
        }
        $rdcCenters = RdcCenter::orderBy('code')->get();
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('isdn.storefront.checkout', compact('cart', 'rdcCenters', 'total'));
    }

    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('storefront.index');
    }
}
