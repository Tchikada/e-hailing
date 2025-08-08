@extends('layouts.app')

@section('title', 'Manage Drivers')

@section('content')
<div class="container">
    <h1>Driver Management</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>License No</th>
                <th>Vehicle Model</th>
                <th>Vehicle Plate</th>
                <th>City</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($drivers as $driver)
            <tr>
                <td>{{ $driver->id }}</td>
                <td>{{ $driver->user_id }}</td>
                <td>{{ $driver->license_no }}</td>
                <td>{{ $driver->vehicle_model }}</td>
                <td>{{ $driver->vehicle_plate }}</td>
                <td>{{ $driver->city }}</td>
                <td>{{ $driver->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No drivers found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
