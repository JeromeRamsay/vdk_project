<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Services\DummyDataService;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Exception;

class DashboardController extends Controller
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

    public function index()
    {
        try {
            if (!$this->isDatabaseAvailable()) {
                return Inertia::render('Admin/Dashboard', [
                    'vehicles' => DummyDataService::getDummyVehicles(),
                    'stats' => DummyDataService::getDummyStats(),
                    'isDemoMode' => true
                ]);
            }

            $vehicles = Vehicle::latest()->get();

            $stats = [
                'total' => Vehicle::count(),
                'available' => Vehicle::where('status', 'available')->count(),
                'sold' => Vehicle::where('status', 'sold')->count(),
                'reserved' => Vehicle::where('status', 'reserved')->count(),
            ];

            return Inertia::render('Admin/Dashboard', [
                'vehicles' => $vehicles,
                'stats' => $stats,
                'isDemoMode' => false
            ]);
        } catch (Exception $e) {
            return Inertia::render('Admin/Dashboard', [
                'vehicles' => DummyDataService::getDummyVehicles(),
                'stats' => DummyDataService::getDummyStats(),
                'isDemoMode' => true
            ]);
        }
    }
}
