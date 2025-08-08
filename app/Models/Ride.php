<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'passenger_id',     // User ID of the passenger
        'driver_id',        // User ID of the driver
        'pickup_location',  // Pickup point
        'dropoff_location', // Dropoff point
        'status',           // pending, accepted, completed, cancelled
        'fare',             // Cost of the ride
        'start_time',       // When the ride started
        'end_time',         // When it ended
    ];

    // Relationships

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }
}
