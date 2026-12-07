<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPartner extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'vehicle_type',
        'vehicle_number',
        'current_latitude',
        'current_longitude',
        'is_online',
        'is_available',
        'last_location_update_at'
    ];

    protected $casts = [
        'last_location_update_at' => 'datetime',
        'is_online' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
