<?php

namespace App\Http\Controllers;

use App\Models\RdcCenter;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index()
    {
        $outlets = RdcCenter::withCount('users')->orderby('code')->get();
        return view('isdn.outlets.index', compact('outlets'));
    }

    public function create()
    {
        return view('isdn.outlets.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:rdc_centers,code',
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        RdcCenter::create($data);
        return redirect()->route('outlets.index')->with('status', 'Sub Outlet created successfully.');
    }

    public function edit(RdcCenter $outlet)
    {
        return view('isdn.outlets.form', compact('outlet'));
    }

    public function update(Request $request, RdcCenter $outlet)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:rdc_centers,code,'.$outlet->id,
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        $outlet->update($data);
        return redirect()->route('outlets.index')->with('status', 'Sub Outlet updated successfully.');
    }

    public function destroy(RdcCenter $outlet)
    {
        if ($outlet->orders()->count() > 0 || $outlet->users()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete Sub Outlet because it has associated orders or users.']);
        }
        $outlet->delete();
        return redirect()->route('outlets.index')->with('status', 'Sub Outlet removed successfully.');
    }
}
