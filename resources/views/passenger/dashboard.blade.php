@extends('layouts.app')

@section('title', 'Passenger Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Passenger Dashboard</h1>
    <p class="lead">Welcome, {{ Auth::user()->name }}!</p>

    {{-- Stats cards --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary">
                <div class="card-header">Available Drivers</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $driversCount ?? 0 }}</h3>
                    <p class="card-text">Drivers ready to take your ride requests.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success">
                <div class="card-header">Completed Rides</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $completedRides ?? 0 }}</h3>
                    <p class="card-text">Rides you have completed so far.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Available drivers list --}}
    <div class="card mb-4">
        <div class="card-header bg-info text-white">Available Drivers & Vehicles</div>
        <div class="card-body p-0">
            @if($availableDrivers && count($availableDrivers) > 0)
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Driver Name</th>
                            <th>Vehicle Model</th>
                            <th>Plate Number</th>
                            <th>Location</th>
                            <th>Fare (ZWL)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($availableDrivers as $driver)
                            <tr>
                                <td>{{ $driver->user->name ?? 'N/A' }}</td>
                                <td>{{ $driver->vehicle_model }}</td>
                                <td>{{ $driver->vehicle_plate }}</td>
                                <td>{{ $driver->city }}</td>
                                <td>{{ number_format($driver->fare ?? 0, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center my-3">No available drivers at the moment.</p>
            @endif
        </div>
    </div>

    {{-- Logout button --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection
