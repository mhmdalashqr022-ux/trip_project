<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
       
        protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',

    ];

     public function admin()
        {
            return $this->hasOne(Admin::class);
        }

    public function employee()
        {
            return $this->hasOne(Employee::class);
        }

     public function driver()
        {
            return $this->hasOne(Driver::class);
        }

     public function traveler()
        {
            return $this->hasOne(Traveler::class);
        }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
