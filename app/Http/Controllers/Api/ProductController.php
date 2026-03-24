<?php // app/Http/Controllers/Api/ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'promotions' => fn($q) => $q->active()])
            ->where('is_active', true);

        // Filters
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('min_price')) {
            $query->where('unit_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('unit_price', '<=', $request->max_price);
        }

        if ($request->boolean('promotion')) {
            $query->whereHas('promotions', fn($q) => $q->active());
        }

        // Sorting
        switch ($request->sort) {
            case 'price_asc':  $query->orderBy('unit_price', 'asc'); break;
            case 'price_desc': $query->orderBy('unit_price', 'desc'); break;
            case 'name_asc':   $query->orderBy('name', 'asc'); break;
            default:           $query->orderBy('created_at', 'desc'); break;
        }

        // Load inventory for user's RDC or requested RDC
        $rdcId = $request->rdc_center_id ?: auth()->user()->rdc_center_id;
        if ($rdcId) {
            $query->with(['inventories' => fn($q) => $q->where('rdc_center_id', $rdcId)]);
        } else {
            // Default to first RDC as instructed
            $firstRdcId = \App\Models\RdcCenter::value('id');
            if ($firstRdcId) {
                $query->with(['inventories' => fn($q) => $q->where('rdc_center_id', $firstRdcId)]);
            }
        }

        $products = $query->paginate(15);

        return ProductResource::collection($products)->response();
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['category', 'promotions' => fn($q) => $q->active(), 'inventories'])
            ->findOrFail($id);

        return (new ProductResource($product))->response();
    }
}
