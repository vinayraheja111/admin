<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Branch;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with(['branch', 'category'])
            ->whereHas('branch', function ($query) {
                $query->where('owner_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('owner.menu-items.index', compact('menuItems'));
    }

    public function create()
    {
        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        $categories = Category::whereIn('branch_id', $branches->pluck('id'))
            ->where('is_active', 1)
            ->get();

        return view('owner.menu-items.create', compact('branches', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')->where(function ($query) {
                    $query->where('owner_id', Auth::id())
                          ->where('is_active', 1);
                }),
            ],
            'category_id' => 'required|integer',
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_vegetarian' => 'required|boolean',
            'is_available' => 'nullable|boolean',
        ]);

        $category = Category::where('id', $validated['category_id'])
            ->where('branch_id', $validated['branch_id'])
            ->where('is_active', 1)
            ->firstOrFail();

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('menu-items', 'public');
        }

        MenuItem::create([
            'branch_id' => $validated['branch_id'],
            'category_id' => $category->id,
            'item_name' => $validated['item_name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $image,
            'is_vegetarian' => $validated['is_vegetarian'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('owner.menu-items.index')
            ->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menuItem)
    {
        abort_unless(
            $menuItem->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        $branches = Branch::where('owner_id', Auth::id())
            ->where('is_active', 1)
            ->get();

        $categories = Category::whereIn('branch_id', $branches->pluck('id'))->where('is_active', 1)->get();

        return view('owner.menu-items.edit', compact(
            'menuItem', 'branches', 'categories'
        ));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        abort_unless(
            $menuItem->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        $validated = $request->validate([
            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')->where(function ($query) {
                    $query->where('owner_id', Auth::id())
                          ->where('is_active', 1);
                }),
            ],
            'category_id' => 'required|integer',
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_vegetarian' => 'required|boolean',
            'is_available' => 'nullable|boolean',
        ]);

        $category = Category::where('id', $validated['category_id'])
            ->where('branch_id', $validated['branch_id'])
            ->where('is_active', 1)
            ->firstOrFail();

        $image = $menuItem->image;

        if ($request->hasFile('image')) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }

            $image = $request->file('image')->store('menu-items', 'public');
        }

        $menuItem->update([
            'branch_id' => $validated['branch_id'],
            'category_id' => $category->id,
            'item_name' => $validated['item_name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $image,
            'is_vegetarian' => $validated['is_vegetarian'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('owner.menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        abort_unless(
            $menuItem->branch()->where('owner_id', Auth::id())->exists(),
            403
        );

        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }

        $menuItem->delete();

        return redirect()->route('owner.menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
