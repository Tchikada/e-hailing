@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="text-center mb-4">
                <h2 class="fw-bold">Welcome, {{ auth()->user()->name }}!</h2>
                <p class="lead text-muted">Your role: <span class="badge bg-info text-dark">{{ ucfirst(auth()->user()->role) }}</span></p>
            </div>

            @if(auth()->user()->isDriver())
            <div class="card shadow-sm mb-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Driver Panel</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Manage your vehicle and rides here.</p>
                    <a href="{{ route('driver.vehicle') }}" class="btn btn-primary btn-lg">Register Vehicle</a>
                </div>
            </div>
            @endif

            @if(auth()->user()->isPassenger())
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Passenger Panel</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">You can request rides here (coming soon!).</p>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
