<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'from_city',
        'to_city',
        'distance_km',
        'duration_hours',
        'stops',
        'active'
    ];

    protected $casts = [
        'distance_km' => 'integer',
        'duration_hours' => 'integer',
        'stops' => 'array',
        'active' => 'boolean'
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}