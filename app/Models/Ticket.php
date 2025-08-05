<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = [
        'booking_id',
        'is_modified',
        'issued_at',
    ];
    // التذكرة تتعلق بحجز واحد
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
