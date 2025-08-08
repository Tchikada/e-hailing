<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes (no auth)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require auth)
Route::middleware('auth:sanctum')->group(function () {
    // Get current logged in user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout user
    Route::post('/logout', [AuthController::class, 'logout']);

    // Driver-specific: register vehicle
    Route::post('/driver/register-vehicle', [DriverController::class, 'registerVehicle']);
});
