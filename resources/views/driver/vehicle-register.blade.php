@extends('layouts.app')

@section('title', 'Register Vehicle')

@section('content')
<div class="container">
    <h2>Register Your Vehicle</h2>

    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/driver/register-vehicle') }}">
        @csrf
        <div class="mb-3">
            <label for="license_no" class="form-label">License Number</label>
            <input type="text" class="form-control" id="license_no" name="license_no" value="{{ old('license_no') }}" required>
        </div>
        <div class="mb-3">
            <label for="vehicle_model" class="form-label">Vehicle Model</label>
            <input type="text" class="form-control" id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model') }}" required>
        </div>
        <div class="mb-3">
            <label for="vehicle_plate" class="form-label">Vehicle Plate</label>
            <input type="text" class="form-control" id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate') }}" required>
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <input type="text" class="form-control" id="city" name="city" value="{{ old('city') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Register Vehicle</button>
    </form>
</div>
@endsection
