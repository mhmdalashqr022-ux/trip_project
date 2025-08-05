<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;


    protected $fillable = ['user_id', 'admin_id', 'permission_type'];//

    // علاقة One-to-One مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // الموظف يتبع لمدير واحد
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    // الموظف يشرف على عدة سائقين
    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    // الموظف ينشئ أو يعدل عدة رحلات
    public function trips()
    {
        return $this->hasMany(Trip::class, 'updated_by_employee_id');
    }

    // الموظف مسؤول عن عدة مركبات
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}
