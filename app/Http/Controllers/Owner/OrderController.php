<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function ownerOrders()
    {
        return Order::whereHas('branch', function ($query) {
            $query->where('owner_id', Auth::id());
        });
    }

    public function index(Request $request)
    {
        $query = $this->ownerOrders()
            ->with(['branch', 'customer', 'items'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        $pendingCount = $this->ownerOrders()
            ->where('status', 'pending')->count();

        $acceptedCount = $this->ownerOrders()
            ->where('status', 'accepted')->count();

        $preparingCount = $this->ownerOrders()
            ->where('status', 'preparing')->count();

        $completedCount = $this->ownerOrders()
            ->where('status', 'delivered')->count();

        return view('owner.orders.index', compact(
            'orders',
            'pendingCount',
            'acceptedCount',
            'preparingCount',
            'completedCount'
        ));
    }

    public function show(Order $order)
    {
        $this->authorizeOwner($order);

        $order->load(['branch', 'customer', 'items.menuItem']);

        return view('owner.orders.show', compact('order'));
    }

    public function accept(Order $order)
    {
        $this->authorizeOwner($order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be accepted.');
        }

        $order->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        return back()->with('success', 'Order accepted successfully.');
    }

    public function reject(Request $request, Order $order)
    {
        $this->authorizeOwner($order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be rejected.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $order->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_at' => now(),
        ]);

        return back()->with('success', 'Order rejected successfully.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOwner($order);

        $request->validate([
            'status' => 'required|in:preparing,ready_for_pickup',
        ]);

        $allowedTransitions = [
            'accepted' => ['preparing'],
            'preparing' => ['ready_for_pickup'],
        ];

        $currentStatus = $order->status;
        $newStatus = $request->status;

        if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
            return back()->with('error', 'Invalid order status transition.');
        }

        $order->update([
            'status' => $newStatus,
        ]);

        return back()->with('success', 'Order status updated successfully.');
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless(
            $order->branch()
                ->where('owner_id', Auth::id())
                ->exists(),
            403
        );    
    }

}

