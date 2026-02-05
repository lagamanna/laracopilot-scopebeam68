<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_date',
        'departure_time',
        'arrival_time',
        'base_price',
        'available_seats',
        'booked_seats',
        'active'
    ];

    protected $casts = [
        'departure_date' => 'date',
        'base_price' => 'decimal:2',
        'available_seats' => 'array',
        'booked_seats' => 'array',
        'active' => 'boolean'
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getAvailableSeatsCountAttribute()
    {
        return count($this->available_seats ?? []);
    }
}