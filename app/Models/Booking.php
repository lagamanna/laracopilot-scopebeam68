<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_reference',
        'schedule_id',
        'agent_id',
        'passenger_name',
        'passenger_email',
        'passenger_phone',
        'passenger_age',
        'passenger_gender',
        'seat_numbers',
        'total_seats',
        'base_price',
        'service_charge',
        'total_amount',
        'booking_type',
        'status'
    ];

    protected $casts = [
        'seat_numbers' => 'array',
        'total_seats' => 'integer',
        'passenger_age' => 'integer',
        'base_price' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function commission()
    {
        return $this->hasOne(Commission::class);
    }

    public static function generateBookingReference()
    {
        return 'BUS' . strtoupper(uniqid());
    }
}