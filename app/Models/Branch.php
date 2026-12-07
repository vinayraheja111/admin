<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
     protected $fillable = [
        'branch_name',
        'branch_code',
        'phone',
        'address',
        'latitude',
        'longitude',
        'delivery_radius_km',
        'owner_id',
        'is_active',
        'accepting_orders',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
