<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle_seat extends Model
{
    use HasFactory;
    protected $fillable = ['vehicle_id', 'seat_number', 'is_selected'];

    // المقعد يتبع لمركبة واحدة
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }



    public function availableSeats($tripId)
{
    // جلب الرحلة مع المركبة والمقاعد
    $trip = Trip::with('vehicle.seats')->findOrFail($tripId);

    // جلب مقاعد الرحلة المحجوزة
    $bookedSeatIds = Booking::where('trip_id', $tripId)->pluck('seat_id')->toArray();

    // تصفية المقاعد المتاحة
    $availableSeats = $trip->vehicle->seats->filter(function ($seat) use ($bookedSeatIds) {
        return !in_array($seat->id, $bookedSeatIds) && !$seat->is_selected;
    })->values();

    return response()->json($availableSeats);
}
}
