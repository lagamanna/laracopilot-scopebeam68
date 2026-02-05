<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCharge extends Model
{
    protected $fillable = [
        'setting_key',
        'charge_type',
        'charge_value'
    ];

    protected $casts = [
        'charge_value' => 'decimal:2'
    ];

    public static function getServiceCharge()
    {
        $setting = self::where('setting_key', 'guest_service_charge')->first();
        return $setting ?? self::create([
            'setting_key' => 'guest_service_charge',
            'charge_type' => 'fixed',
            'charge_value' => 25.00
        ]);
    }

    public static function calculateCharge($basePrice)
    {
        $setting = self::getServiceCharge();
        if ($setting->charge_type === 'percentage') {
            return ($basePrice * $setting->charge_value) / 100;
        }
        return $setting->charge_value;
    }
}