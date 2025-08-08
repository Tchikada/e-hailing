<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id',    // The ride this rating belongs to
        'user_id',    // The user who gave the rating (passenger or driver)
        'score',      // Numeric rating, e.g., 1 to 5
        'comment',    // Optional textual feedback
    ];

    // A rating belongs to a ride
    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }

    // A rating belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
