<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    public $timestamps = false;
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'dob',
        'profile_picture',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function qualifications()
    {
        return $this->hasMany(Qualification::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function permanentAddress()
    {
        return $this->hasOne(Address::class)->where('type', 'permanent');
    }

    public function currentAddress()
    {
        return $this->hasOne(Address::class)->where('type', 'current');
    }
}


// protected static function boot()
// {
//     parent::boot();

//     static::deleting(function ($user) {
//         $user->qualifications()->delete();
//         $user->experiences()->delete();
//         $user->addresses()->delete();
//     });
// }
