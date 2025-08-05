<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
      protected $fillable = [
        'driver_id',
        'employee_id',
        'seat_count',
        'year_of_manufacture',
        'type',
        'plate_number',
    ];

    // المركبة تابعة لسائق واحد
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // المركبة مخصصة من قبل موظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // المركبة تُستخدم في عدة رحلات
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    // المركبة تحتوي على عدة مقاعد
    public function seats()
    {
        return $this->hasMany(Vehicle_Seat::class);
    }
}
