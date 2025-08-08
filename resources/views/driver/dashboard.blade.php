@extends('layouts.app')

@section('title', 'Driver Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Driver Dashboard</h1>
    <p class="lead">Welcome, {{ Auth::user()->name }}!</p>

    {{-- Stats cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-header">Registered Vehicles</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $vehicleCount ?? 0 }}</h3>
                    <p class="card-text">Vehicles linked to your account.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-header">Completed Rides</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $completedRides ?? 0 }}</h3>
                    <p class="card-text">Rides you have completed.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-header">Pending Requests</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $pendingRides ?? 0 }}</h3>
                    <p class="card-text">Ride requests awaiting your confirmation.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Action buttons --}}
    <div class="mb-3">
        <a href="{{ route('driver.vehicle') }}" class="btn btn-primary me-2">Register Vehicle</a>
        <a href="{{ route('driver.rides') ?? '#' }}" class="btn btn-secondary">View
