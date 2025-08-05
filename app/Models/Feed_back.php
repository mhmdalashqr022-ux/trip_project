<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feed_back extends Model
{
    use HasFactory;
      protected $fillable = ['traveler_id', 'trip_id', 'comment', 'rating'];

    // التقييم أُرسل من قبل مسافر
    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }

    // التقييم يخص رحلة معينة
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
