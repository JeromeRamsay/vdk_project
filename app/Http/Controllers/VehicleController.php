<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Services\DummyDataService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Exception;

class VehicleController extends Controller
{
    /**
     * Check if database is available
     */
    private function isDatabaseAvailable()
    {
        try {
            DB::connection()->getPdo();
            return DB::connection()->getDatabaseName() !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            if (!$this->isDatabaseAvailable()) {
                return Inertia::render('Vehicles/Index', [
                    'vehicles' => DummyDataService::getDummyVehicles(),
                    'isDemoMode' => true
                ]);
            }

            $vehicles = Vehicle::where('status', 'available')
                ->latest()
                ->get();

            return Inertia::render('Vehicles/Index', [
                'vehicles' => $vehicles,
                'isDemoMode' => false
            ]);
        } catch (Exception $e) {
            return Inertia::render('Vehicles/Index', [
                'vehicles' => DummyDataService::getDummyVehicles(),
                'isDemoMode' => true
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()->route('home')->with('error', 'Database is currently unavailable. Please try again later.');
        }
        return Inertia::render('Vehicles/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()->route('home')->with('error', 'Database is currently unavailable. Cannot create vehicles.');
        }

        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string|max:255',
            'transmission' => 'required|in:automatic,manual',
            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'vin' => 'required|string|unique:vehicles,vin',
            'status' => 'required|in:available,sold,reserved',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('vehicles', 'public');
        }

        Vehicle::create($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Vehicle created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            if (!$this->isDatabaseAvailable()) {
                return Inertia::render('Vehicles/Show', [
                    'vehicle' => DummyDataService::getDummyVehicleById($id),
                    'isDemoMode' => true
                ]);
            }

            $vehicle = Vehicle::findOrFail($id);

            return Inertia::render('Vehicles/Show', [
                'vehicle' => $vehicle,
                'isDemoMode' => false
            ]);
        } catch (Exception $e) {
            return Inertia::render('Vehicles/Show', [
                'vehicle' => DummyDataService::getDummyVehicleById($id),
                'isDemoMode' => true
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()->route('home')->with('error', 'Database is currently unavailable. Please try again later.');
        }

        $vehicle = Vehicle::findOrFail($id);

        return Inertia::render('Vehicles/Edit', [
            'vehicle' => $vehicle
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()->route('home')->with('error', 'Database is currently unavailable. Cannot update vehicles.');
        }

        $vehicle = Vehicle::findOrFail($id);

        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string|max:255',
            'transmission' => 'required|in:automatic,manual',
            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'vin' => 'required|string|unique:vehicles,vin,' . $vehicle->id,
            'status' => 'required|in:available,sold,reserved',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($vehicle->image) {
                Storage::disk('public')->delete($vehicle->image);
            }
            $validated['image'] = $request->file('image')->store('vehicles', 'public');
        }

        $vehicle->update($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()->route('home')->with('error', 'Database is currently unavailable. Cannot delete vehicles.');
        }

        $vehicle = Vehicle::findOrFail($id);

        if ($vehicle->image) {
            Storage::disk('public')->delete($vehicle->image);
        }

        $vehicle->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Vehicle deleted successfully.');
    }
}
