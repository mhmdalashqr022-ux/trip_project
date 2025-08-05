<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id'];

    // علاقة One-to-One مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة One-to-Many: كل مدير يشرف على عدة موظفين
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
