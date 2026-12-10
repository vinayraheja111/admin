<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $partner = DeliveryPartner::where('user_id', Auth::id())
            ->firstOrFail();

        $orders = Order::where('delivery_partner_id', $partner->id);

        $totalDeliveries = (clone $orders)
            ->where('status', 'delivered')
            ->count();

        $activeOrders = (clone $orders)
            ->whereIn('status', [
                'accepted',
                'preparing',
                'ready_for_pickup',
            ])
            ->count();

        $todayDeliveries = (clone $orders)
            ->where('status', 'delivered')
            ->whereDate('delivered_at', today())
            ->count();

        $pendingOrders = (clone $orders)
            ->where('status', 'assigned')
            ->count();

        $recentOrders = (clone $orders)
            ->with('branch')
            ->latest()
            ->take(5)
            ->get();

        return view('delivery.dashboard', compact(
            'partner',
            'totalDeliveries',
            'activeOrders',
            'todayDeliveries',
            'pendingOrders',
            'recentOrders'
        ));
    }


    public function toggleAvailability()
    {
        $partner = \App\Models\DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        // Check whether partner already has an active delivery
        $hasActiveOrder = \App\Models\Order::where(
            'delivery_partner_id',
            $partner->id
        )->whereIn('status', [
            'assigned',
            'accepted',
            'picked_up',
            'out_for_delivery',
        ])->exists();

        if ($partner->is_online) {
            // Partner wants to go offline
            $partner->update([
                'is_online' => false,
                'is_available' => false,
            ]);

            return back()->with('success', 'You are now Offline.');
        }

        if ($hasActiveOrder) {
            return back()->with(
                'error',
                'Please complete your active delivery before going Online.'
            );
        }

        // Partner wants to go online
        $partner->update([
            'is_online' => true,
            'is_available' => true,
        ]);

        return back()->with('success', 'You are now Online and available for orders.');
    }


    public function assignments()
    {
        $partner = \App\Models\DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $assignments = \App\Models\Order::with('branch')
            ->where('delivery_partner_id', $partner->id)
            ->where('delivery_status', 'assigned')
            ->latest()
            ->paginate(10);

        return view('delivery.assignments.index', compact(
            'partner',
            'assignments'
        ));
    }


    public function acceptAssignment($id)
    {
        $partner = \App\Models\DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        if (!$partner->is_online || !$partner->is_available) {
            return back()->with('error', 'You are not available for deliveries.');
        }

        $order = DB::transaction(function () use ($id, $partner) {

            $order = \App\Models\Order::where('id', $id)
                ->where('delivery_partner_id', $partner->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->delivery_status !== 'assigned') {
                abort(403, 'This assignment is no longer available.');
            }

            $order->update([
                'delivery_status' => 'accepted',
            ]);

            $partner->update([
                'is_available' => false,
            ]);

            return $order;
        });

        return redirect()
            ->route('delivery.assignments')
            ->with('success', 'Order assignment accepted successfully.');
    }


    public function rejectAssignment(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $partner = \App\Models\DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        DB::transaction(function () use ($id, $partner, $request) {

            $order = \App\Models\Order::where('id', $id)
                ->where('delivery_partner_id', $partner->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->delivery_status !== 'assigned') {
                abort(403, 'This assignment is no longer available.');
            }

            $order->update([
                'delivery_status' => 'rejected',
                'delivery_rejection_reason' => $request->reason,
                'delivery_partner_id' => null,
            ]);

            $partner->update([
                'is_available' => true,
            ]);
        });

        return redirect()
            ->route('delivery.assignments')
            ->with('success', 'Assignment rejected. The order can be reassigned.');
    }


    public function myDeliveries()
    {
        $partner = \App\Models\DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $deliveries = \App\Models\Order::with('branch')
            ->where('delivery_partner_id', $partner->id)
            ->whereIn('delivery_status', [
                'accepted',
                'picked_up',
            ])
            ->latest()
            ->paginate(10);

        return view('delivery.deliveries.index', compact(
            'partner',
            'deliveries'
        ));
    }


    public function updateDeliveryStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'delivery_status' => 'required|in:picked_up,delivered',
        ]);

        $partner = DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        DB::transaction(function () use ($validated, $id, $partner) {

            $order = Order::where('id', $id)
                ->where('delivery_partner_id', $partner->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['delivery_status'];

            if (
                $newStatus === 'picked_up' &&
                $order->delivery_status !== 'accepted'
            ) {
                abort(403, 'This order cannot be marked as picked up.');
            }

            if (
                $newStatus === 'delivered' &&
                $order->delivery_status !== 'picked_up'
            ) {
                abort(403, 'Please pick up the order first.');
            }

            $order->delivery_status = $newStatus;

            if ($newStatus === 'delivered') {

                $order->delivered_at = now();

                // Fixed delivery partner earning
                $order->delivery_earning = 30;

            }

            $order->save();

            if ($newStatus === 'delivered' && $partner->is_online) {
                $partner->update([
                    'is_available' => true
                ]);
            }
        });

        return back()->with(
            'success',
            $validated['delivery_status'] === 'picked_up'
                ? 'Order marked as picked up successfully.'
                : 'Delivery completed! ₹30 earning added.'
        );
    }

    public function history()
    {
        $partner = DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $history = Order::with('branch')
            ->where('delivery_partner_id', $partner->id)
            ->where('delivery_status', 'delivered')
            ->latest('delivered_at')
            ->paginate(10);

        return view('delivery.history.index', compact(
            'partner',
            'history'
        ));
    }

    public function earnings()
    {
        $partner = DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $completedOrders = Order::where('delivery_partner_id', $partner->id)
            ->where('delivery_status', 'delivered');

        $totalEarnings = (clone $completedOrders)->sum('delivery_earning');

        $todayEarnings = (clone $completedOrders)
            ->whereDate('delivered_at', today())
            ->sum('delivery_earning');

        $totalCompleted = (clone $completedOrders)->count();

        $recentEarnings = (clone $completedOrders)
            ->with('branch')
            ->latest('delivered_at')
            ->paginate(10);

        return view('delivery.earnings.index', compact(
            'partner',
            'totalEarnings',
            'todayEarnings',
            'totalCompleted',
            'recentEarnings'
        ));
    }

    public function profile()
    {
        $partner = DeliveryPartner::with(['user', 'city'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('delivery.profile.index', compact('partner'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'vehicle_type' => 'required|string|max:50',
            'vehicle_number' => 'nullable|string|max:30',
        ]);

        $partner = DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $partner->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

   public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $partner = DeliveryPartner::where('user_id', auth()->id())
            ->firstOrFail();

        $partner->update([
            'current_latitude' => $validated['latitude'],
            'current_longitude' => $validated['longitude'],
            'last_location_update_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully.',
        ]);
    }





}
