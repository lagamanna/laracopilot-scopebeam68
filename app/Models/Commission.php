<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $fillable = [
        'booking_id',
        'agent_id',
        'commission_amount',
        'commission_type',
        'commission_value',
        'status'
    ];

    protected $casts = [
        'commission_amount' => 'decimal:2',
        'commission_value' => 'decimal:2'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}