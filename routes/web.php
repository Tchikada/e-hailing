<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\RideController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root URL to login or dashboard based on authentication and role
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(auth()->user()->role . '.dashboard')
        : redirect()->route('login');
});

// Guest routes (unauthenticated users)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'webLogin']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'webRegister']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'webLogout'])->name('logout');

    // Admin routes group
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Users management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');

        // Drivers management
        Route::get('/drivers', [AdminDriverController::class, 'index'])->name('drivers.index');
        Route::get('/drivers/pending', [AdminDriverController::class, 'pending'])->name('drivers.pending');

        // Approve/reject driver routes (POST)
        Route::post('/drivers/{driver}/approve', [AdminDriverController::class, 'approve'])->name('drivers.approve');
        Route::post('/drivers/{driver}/reject', [AdminDriverController::class, 'reject'])->name('drivers.reject');

        // Rides management
        Route::get('/rides', [RideController::class, 'index'])->name('rides.index');
        Route::get('/rides/statistics', [RideController::class, 'statistics'])->name('rides.statistics');
    });

    // Driver routes
    Route::get('/driver/dashboard', function () {
        return view('driver.dashboard');
    })->name('driver.dashboard');

    Route::get('/driver/vehicle', [DriverController::class, 'showVehicleForm'])->name('driver.vehicle');
    Route::post('/driver/register-vehicle', [DriverController::class, 'registerVehicle'])->name('driver.registerVehicle');

    // Passenger dashboard
    Route::get('/passenger/dashboard', function () {
        return view('passenger.dashboard');
    })->name('passenger.dashboard');
});
