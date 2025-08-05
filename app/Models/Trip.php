<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;
    public $timestamps = false;

      protected $fillable = [
        'driver_id',
        'vehicle_id',
        'employee_id',
        'updated_by_employee_id',
        'departure_city',
        'destination_city',
        'stops',
        'price',
        'discounted_price',
        'departure_time',
        'status',
        'status_updated_at',
    ];

    // الرحلة يقودها سائق
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // الرحلة تُنفذ بواسطة مركبة
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // الرحلة تم إنشاؤها أو تعديلها بواسطة موظف
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'updated_by_employee_id');
    }

    // الرحلة لها عدة حجوزات
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function availableSeats()
{
    $totalSeats = $this->vehicle->seat_count ?? 0;
    $bookedSeats = $this->bookings()->count();
    return $totalSeats - $bookedSeats;
}
}
