<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryAssignmentAttempt extends Model
{
    protected $fillable = [
        'order_id',
        'delivery_partner_id',
        'status',
        'offered_at',
        'responded_at',
    ];

    protected $casts = [
        'offered_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function deliveryPartner()
    {
        return $this->belongsTo(DeliveryPartner::class);
    }
}