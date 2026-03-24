<?php // app/Http/Controllers/Web/Logistics/VehicleController.php
namespace App\Http\Controllers\Web\Logistics;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $rdcId = $user->rdc_center_id;

        $query = Vehicle::query()->with(['currentRoute.driver']);

        if ($rdcId) {
            $query->where('rdc_center_id', $rdcId);
        } elseif (!$user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            $query->whereRaw('1 = 0');
        }

        $vehicles = $query->latest()->paginate(15);
        return view('logistics.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('logistics.vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'license_plate' => 'required|string|unique:vehicles,license_plate',
            'type'          => 'required|string|max:100',
            'capacity'      => 'required|numeric|min:0',
        ]);

        $vehicle = new Vehicle($request->only(['license_plate', 'type', 'capacity']));
        $vehicle->rdc_center_id = auth()->user()->rdc_center_id ?? 1; // Default to North RDC if HQ creates it
        $vehicle->is_active = true;
        $vehicle->save();

        return redirect()->route('logistics.vehicles.index')->with('success', "Vehicle {$vehicle->license_plate} added to fleet.");
    }

    public function edit(Vehicle $vehicle): View
    {
        if (auth()->user()->rdc_center_id && $vehicle->rdc_center_id !== auth()->user()->rdc_center_id) {
            abort(403);
        }
        return view('logistics.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        if (auth()->user()->rdc_center_id && $vehicle->rdc_center_id !== auth()->user()->rdc_center_id) {
            abort(403);
        }

        $request->validate([
            'license_plate' => "required|string|unique:vehicles,license_plate,{$vehicle->id}",
            'type'          => 'required|string|max:100',
            'capacity'      => 'required|numeric|min:0',
            'is_active'     => 'required|boolean',
        ]);

        $vehicle->update($request->only(['license_plate', 'type', 'capacity', 'is_active']));
        return redirect()->route('logistics.vehicles.index')->with('success', "Vehicle metadata updated.");
    }
}
