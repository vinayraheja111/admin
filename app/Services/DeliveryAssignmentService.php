<?php

namespace App\Services;

use App\Models\Order;
use App\Models\DeliveryPartner;
use App\Models\DeliveryAssignmentAttempt;
use Illuminate\Support\Facades\DB;

class DeliveryAssignmentService
{
    public function assignNextPartner(Order $order): bool
    {
        // Pickup order ke liye partner assign nahi hoga
        if ($order->order_type !== 'delivery') {
            return false;
        }

        $order->loadMissing('branch');

        $cityId = $order->branch?->city_id;

        // Customer location aur branch city available honi chahiye
        if (
            !$cityId ||
            !$order->delivery_latitude ||
            !$order->delivery_longitude
        ) {
            $order->update([
                'delivery_status' => 'searching',
            ]);

            return false;
        }

        // Jin partners ko pehle offer bhej chuke hain
        // unko dobara offer nahi karenge
        $attemptedPartnerIds = DeliveryAssignmentAttempt::where(
            'order_id',
            $order->id
        )->pluck('delivery_partner_id');
        // dd($attemptedPartnerIds) ; die;

        // Same city ke online aur available partners
        $partners = DeliveryPartner::where('city_id', $cityId)
            ->where('is_online', true)
            ->where('is_available', true)
            ->whereNotNull('current_latitude')
            ->whereNotNull('current_longitude')
            ->whereNotIn('id', $attemptedPartnerIds)
            ->get();

        if ($partners->isEmpty()) {
            $order->update([
                'delivery_partner_id' => null,
                'delivery_status' => 'searching',
            ]);

            return false;
        }

        // Nearest partner calculate karna
        $nearestPartner = $partners
            ->map(function ($partner) use ($order) {
                $partner->distance = $this->calculateDistance(
                    $order->delivery_latitude,
                    $order->delivery_longitude,
                    $partner->current_latitude,
                    $partner->current_longitude
                );

                return $partner;
            })
            ->sortBy('distance')
            ->first();

        DB::transaction(function () use ($order, $nearestPartner) {

            // Partner ko temporarily reserve karna
            $partner = DeliveryPartner::where('id', $nearestPartner->id)
                ->lockForUpdate()
                ->first();

            if (!$partner || !$partner->is_online || !$partner->is_available) {
                return;
            }

            DeliveryAssignmentAttempt::create([
                'order_id' => $order->id,
                'delivery_partner_id' => $partner->user_id,
                'status' => 'offered',
                'offered_at' => now(),
            ]);

            // Offer pending hai; final acceptance abhi baaki hai
            $order->update([
                'delivery_partner_id' => $partner->user_id,
                'delivery_status' => 'assigned',
            ]);

            // Dusre orders ke liye temporarily unavailable
            $partner->update([
                'is_available' => false,
            ]);
        });

        return true;
    }

    private function calculateDistance(
        $lat1,
        $lon1,
        $lat2,
        $lon2
    ): float {
        $earthRadius = 6371;

        $latDifference = deg2rad($lat2 - $lat1);
        $lonDifference = deg2rad($lon2 - $lon1);

        $a = sin($latDifference / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($lonDifference / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}