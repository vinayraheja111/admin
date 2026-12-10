<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $customerId = Auth::id();

        $totalOrders = Order::where('customer_id', $customerId)->count();

        $activeOrders = Order::where('customer_id', $customerId)
            ->whereIn('status', [
                'pending',
                'accepted',
                'preparing',
                'ready_for_pickup'
            ])
            ->count();

        $completedOrders = Order::where('customer_id', $customerId)
            ->where('status', 'delivered')
            ->count();

        $totalSpent = Order::where('customer_id', $customerId)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $recentOrders = Order::with('branch')
            ->where('customer_id', $customerId)
            ->latest()
            ->take(5)
            ->get();

        $activeOrder = Order::with('branch')
            ->where('customer_id', $customerId)
            ->whereIn('status', [
                'pending',
                'accepted',
                'preparing',
                'ready_for_pickup'
            ])
            ->latest()
            ->first();

        return view('customer.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'completedOrders',
            'totalSpent',
            'recentOrders',
            'activeOrder'
        ));
    }
}
