<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'profile_photo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function notificationSetting()
{
    return $this->hasOne(NotificationSetting::class);
}
    /*
    |--------------------------------------------------------------------------
    | RELATION UMKM
    |--------------------------------------------------------------------------
    */

    public function umkm()
    {
        return $this->hasOne(Umkm::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION ADDRESS
    |--------------------------------------------------------------------------
    */

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION CART
    |--------------------------------------------------------------------------
    */

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION ORDER
    |--------------------------------------------------------------------------
    */

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}