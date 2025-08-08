<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RideController extends Controller
{
    public function index()
    {
        // TODO: Fetch rides and pass to the view
        return view('admin.rides.index');
    }

    public function statistics()
    {
        // TODO: Calculate statistics and pass to the view
        return view('admin.rides.statistics');
    }
}
