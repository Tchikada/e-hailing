@extends('layouts.app')

@section('title', 'Pending Driver Approvals')

@section('content')
<div class="container">
    <h1>Pending Driver Approvals</h1>

    @if($pendingDrivers->isEmpty())
        <p>No drivers pending approval.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Driver ID</th>
                    <th>User ID</th>
                    <th>License No</th>
                    <th>Vehicle Model</th>
                    <th>Vehicle Plate</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendingDrivers as $driver)
                <tr>
                    <td>{{ $driver->id }}</td>
                    <td>{{ $driver->user_id }}</td>
                    <td>{{ $driver->license_no }}</td>
                    <td>{{ $driver->vehicle_model }}</td>
                    <td>{{ $driver->vehicle_plate }}</td>
                    <td>{{ $driver->city }}</td>
                    <td>
                        {{-- Buttons to approve/reject (optional, implement routes/controllers) --}}
                        <form method="POST" action="{{ route('admin.drivers.approve', $driver->id) }}" style="display:inline;">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>

                        <form method="POST" action="{{ route('admin.drivers.reject', $driver->id) }}" style="display:inline;">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
