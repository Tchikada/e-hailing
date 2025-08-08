@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>
    <p class="lead">Welcome, {{ Auth::user()->name }}!</p>

    <div class="row mb-4">
        {{-- Stats Cards --}}
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Users</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $stats['users'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Drivers</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $stats['drivers'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Total Passengers</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $stats['passengers'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Total Rides</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $stats['rides'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Management Links --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-primary">
                <div class="card-header bg-primary text-white">
                    User Management
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><a href="{{ route('admin.users.index') }}" class="btn btn-link">View All Users</a></li>
                        <li><a href="{{ route('admin.users.create') }}" class="btn btn-link">Add New User</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-success">
                <div class="card-header bg-success text-white">
                    Driver Management
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><a href="{{ route('admin.drivers.index') }}" class="btn btn-link">View Drivers</a></li>
                        <li><a href="{{ route('admin.drivers.pending') }}" class="btn btn-link">Pending Approvals</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 border-info">
                <div class="card-header bg-info text-white">
                    Ride Management
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><a href="{{ route('admin.rides.index') }}" class="btn btn-link">View All Rides</a></li>
                        <li><a href="{{ route('admin.rides.statistics') }}" class="btn btn-link">Ride Statistics</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger mt-3">Logout</button>
    </form>
</div>
@endsection
