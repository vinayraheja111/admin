<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $totalCustomers = User::where('role', 'customer')->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers'
        ));
    }

    public function show($id)
    {
        $customer = User::where('role', 'customer')
            ->findOrFail($id);

        $orders = Order::with('branch')
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        $totalOrders = Order::where('customer_id', $customer->id)->count();

        return view('admin.customers.show', compact(
            'customer',
            'orders',
            'totalOrders'
        ));
    }
}