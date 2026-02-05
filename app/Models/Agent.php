<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Agent extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'agency_name',
        'commission_type',
        'commission_value',
        'active'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'commission_value' => 'decimal:2',
        'active' => 'boolean'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function getTotalCommissionAttribute()
    {
        return $this->commissions()->sum('commission_amount');
    }
}