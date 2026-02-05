<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
        'bus_number',
        'bus_name',
        'bus_type',
        'total_seats',
        'seat_layout',
        'amenities',
        'active'
    ];

    protected $casts = [
        'seat_layout' => 'array',
        'total_seats' => 'integer',
        'active' => 'boolean'
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}