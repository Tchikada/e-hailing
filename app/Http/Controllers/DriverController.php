<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Show the vehicle registration form (GET /driver/vehicle)
     */
    public function showVehicleForm()
    {
        return view('driver.vehicle-register'); // Make sure this Blade exists
    }

    /**
     * Handle vehicle registration form submission (POST /driver/register-vehicle)
     */
    public function registerVehicle(Request $request)
    {
        $request->validate([
            'license_no' => 'required|string|max:255',
            'vehicle_model' => 'required|string|max:255',
            'vehicle_plate' => 'required|string|max:255|unique:drivers,vehicle_plate',
            'city' => 'required|string|max:255',
        ]);

        $driver = Driver::create([
            'user_id' => auth()->id(),
            'license_no' => $request->license_no,
            'vehicle_model' => $request->vehicle_model,
            'vehicle_plate' => $request->vehicle_plate,
            'city' => $request->city,
        ]);

        return redirect()->route('driver.vehicle')->with('success', 'Vehicle registered successfully!');
    }

    /**
     * Optional: Show all vehicles registered by the authenticated driver
     */
    public function listVehicles()
    {
        $vehicles = Driver::where('user_id', auth()->id())->get();
        return view('driver.vehicles-list', compact('vehicles'));
    }
}
