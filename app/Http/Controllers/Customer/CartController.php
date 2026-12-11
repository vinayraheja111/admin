<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Cart page
    
    public function index()
    {
        $cart = session()->get('cart', []);

        // Branch ID ko cart items se alag rakho
        $items = collect($cart)->except('_branch_id');

        $subtotal = $items->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $totalItems = $items->sum('quantity');

        return view('customer.cart', compact(
            'cart',
            'items',
            'subtotal',
            'totalItems'
        ));
    }


    // Add item to cart
    public function add(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1|max:20',
        ]);

        $menuItem = MenuItem::where('id', $request->menu_item_id)
            ->where('is_available', 1)
            ->firstOrFail();

        $selectedBranchId = session('selected_branch_id');

        // Item must belong to selected branch
        if (!$selectedBranchId || $menuItem->branch_id != $selectedBranchId) {
            return back()->with('error', 'Please select the correct branch.');
        }

        $cart = session()->get('cart', []);

        // Prevent mixing items from different branches
        if (!empty($cart) && ($cart['_branch_id'] ?? null) != $selectedBranchId) {
            return back()->with('error', 'Your cart contains items from another branch.');
        }

        $quantity = $request->quantity ?? 1;
        $itemId = $menuItem->id;

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $quantity;
        } else {
            $cart[$itemId] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->item_name ?? $menuItem->name,
                'price' => $menuItem->price,
                'quantity' => $quantity,
                'image' => $menuItem->image ?? null,
            ];
        }

        $cart['_branch_id'] = $selectedBranchId;

        session()->put('cart', $cart);

        return back()->with('success', 'Item added to cart successfully!');
    }

    // Update item quantity
    public function update(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        $cart = session()->get('cart', []);

        $itemId = $request->menu_item_id;

        if (!isset($cart[$itemId])) {
            return back()->with('error', 'Item not found in cart.');
        }

        $cart[$itemId]['quantity'] = $request->quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated successfully!');
    }

    // Remove item from cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        if (count(array_filter(
            $cart,
            fn($key) => $key !== '_branch_id',
            ARRAY_FILTER_USE_KEY
        )) === 0) {
            session()->forget('cart');
        } else {
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed from cart.');
    }
}
