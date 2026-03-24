<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Contracts\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $role = $user?->primaryRole?->slug;

        $query = Inventory::query()->with(['product', 'rdcCenter'])->orderByDesc('updated_at');

        if ($role === 'rdc_staff' && $user->rdc_center_id) {
            $query->where('rdc_center_id', $user->rdc_center_id);
        }

        $inventories = $query->paginate(20);
        return view('isdn.inventory.index', compact('inventories'));
    }
}
