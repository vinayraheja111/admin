<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = collect($cart)->except('_branch_id');

        if ($items->isEmpty()) {
            return redirect()->route('customer.menu')
                ->with('error', 'Your cart is empty.');
        }

        $branchId = session('selected_branch_id');

        if (!$branchId || $branchId != ($cart['_branch_id'] ?? null)) {
            return redirect()->route('customer.cart')
                ->with('error', 'Please select your branch again.');
        }

        $branch = Branch::find($branchId);

        if (!$branch) {
            return redirect()->route('customer.menu')
                ->with('error', 'Branch not found.');
        }

        $subtotal = $items->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('customer.checkout', compact(
            'branch',
            'items',
            'subtotal'
        ));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:delivery,pickup',
            'payment_method' => 'required|in:cash,online',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:1000',
            'customer_note' => 'nullable|string|max:500',
        ]);

        $cart = session('cart', []);
        $items = collect($cart)->except('_branch_id');

        if ($items->isEmpty()) {
            return redirect()->route('customer.cart')
                ->with('error', 'Your cart is empty.');
        }

        $branchId = session('selected_branch_id');

        if (!$branchId || $branchId != ($cart['_branch_id'] ?? null)) {
            return redirect()->route('customer.cart')
                ->with('error', 'Invalid cart branch.');
        }

        $branch = Branch::find($branchId);

        if (!$branch || !$branch->is_active || !$branch->accepting_orders) {
            return back()->with('error', 'This branch is not accepting orders.');
        }

        // Database se actual item prices verify karo
        $menuItems = MenuItem::whereIn('id', $items->keys())
            ->where('branch_id', $branchId)
            ->where('is_available', 1)
            ->get()
            ->keyBy('id');

        if ($menuItems->count() !== $items->count()) {
            return redirect()->route('customer.cart')
                ->with('error', 'Some food items are no longer available.');
        }

        $subtotal = 0;

        foreach ($items as $id => $cartItem) {
            $subtotal += $menuItems[$id]->price * $cartItem['quantity'];
        }

        $deliveryFee = $request->order_type === 'delivery' ? 0 : 0;
        $total = $subtotal + $deliveryFee;

        try {
            $order = DB::transaction(function () use (
                $request,
                $items,
                $menuItems,
                $branchId,
                $subtotal,
                $deliveryFee,
                $total
            ) {
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'branch_id' => $branchId,
                    'customer_id' => Auth::id(),
                    'order_type' => $request->order_type,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'pending',
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'discount' => 0,
                    'tax' => 0,
                    'total_amount' => $total,
                    'delivery_address' => $request->order_type === 'delivery'
                        ? $request->delivery_address : null,
                    'customer_note' => $request->customer_note,
                ]);

                foreach ($items as $id => $cartItem) {
                    $menuItem = $menuItems[$id];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_item_id' => $id,
                        'item_name' => $menuItem->item_name ?? $menuItem->name,
                        'unit_price' => $menuItem->price,
                        'quantity' => $cartItem['quantity'],
                        'total_price' => $menuItem->price * $cartItem['quantity'],
                    ]);
                }
            // echo "hello"; die;

                return $order;
            });

            // Order successfully create hone ke baad cart clear
            session()->forget('cart');

            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('success', 'Your order has been placed successfully!');

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Unable to place order. Please try again.');
        }
    }
}
