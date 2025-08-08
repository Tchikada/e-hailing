<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Display a listing of all drivers.
     */
    public function index()
    {
        $drivers = Driver::all();
        return view('admin.drivers.index', compact('drivers'));
    }

    /**
     * Display a listing of pending driver approvals.
     */
    public function pending()
    {
        // Assuming you have a boolean 'approved' column in drivers table
        $pendingDrivers = Driver::where('approved', false)->get();
        return view('admin.drivers.pending', compact('pendingDrivers'));
    }

    /**
     * Optionally add methods to approve/reject drivers here
     */
}
