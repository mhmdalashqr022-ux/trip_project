<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'employee_id', 'license_number'];

    // علاقة One-to-One مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // السائق تم تعيينه من قبل موظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // السائق يقود مركبة واحدة
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class);
    }

    // السائق يقود عدة رحلات
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
