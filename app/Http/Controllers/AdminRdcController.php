<?php

namespace App\Http\Controllers;

use App\Models\RdcCenter;
use Illuminate\Http\Request;

class AdminRdcController extends Controller
{
    public function index()
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        $centers = RdcCenter::withCount(['staff', 'orders', 'inventories'])->get();
        return view('isdn.admin.rdcs.index', compact('centers'));
    }

    public function create()
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        return view('isdn.admin.rdcs.form');
    }

    public function store(Request $request)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:rdc_centers,code|max:10',
            'region' => 'required|string|max:100',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
        ]);

        RdcCenter::create($request->all());

        return redirect()->route('admin.rdcs.index')->with('status', 'Regional Center registered successfully.');
    }

    public function edit(RdcCenter $rdc)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        return view('isdn.admin.rdcs.form', ['center' => $rdc]);
    }

    public function update(Request $request, RdcCenter $rdc)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:rdc_centers,code,'.$rdc->id,
            'region' => 'required|string|max:100',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
        ]);

        $rdc->update($request->all());

        return redirect()->route('admin.rdcs.index')->with('status', 'Regional Center updated.');
    }

    public function destroy(RdcCenter $rdc)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        if ($rdc->orders()->exists() || $rdc->inventories()->exists()) {
             return back()->with('error', 'Cannot delete center with active data.');
        }
        $rdc->delete();
        return redirect()->route('admin.rdcs.index')->with('status', 'Regional Center decommissioned.');
    }
}
