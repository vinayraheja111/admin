<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Customer ke saare orders
    public function index()
    {
        $orders = Order::with('branch')
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    // Single order ki details
    public function show($id)
    {
        $order = Order::with(['branch', 'items'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('customer.orders.show', compact('order'));
    }
}