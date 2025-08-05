<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
      protected $fillable = [
        'traveler_id',
        'trip_id',
        'vehicle_seat_id',
        'booking_time',
        'status',
    ];

    // الحجز يخص مسافر واحد
    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }

    // الحجز متعلق برحلة واحدة
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    // الحجز متعلق بمقعد محدد
    public function seat()
    {
        return $this->belongsTo(Vehicle_Seat::class, 'vehicle_seat_id');
    }

    // الحجز ينتج عنه تذكرة واحدة
    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }
}
