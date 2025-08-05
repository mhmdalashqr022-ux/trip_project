<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Traveler extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'gender'];

    // علاقة One-to-One مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // المسافر يقوم بعدة حجوزات
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // المسافر يرسل تقييمات لعدة رحلات
    public function feedbacks()
    {
        return $this->hasMany(Feed_back::class);
    }
}
