<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Branch;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Active branches
        $branches = Branch::where('is_active', 1)
            ->where('accepting_orders', 1)
            ->get();

        // Abhi testing ke liye first active branch
        $branchId = $request->branch_id
            ?? session('selected_branch_id')
            ?? $branches->first()?->id;

        if (!$branchId) {
            return view('customer.menu', [
                'branches' => $branches,
                'categories' => collect(),
                'menuItems' => collect(),
                'selectedBranch' => null,
            ]);
        }

        $selectedBranch = Branch::findOrFail($branchId);

        session(['selected_branch_id' => $selectedBranch->id]);

        $categories = Category::where('branch_id', $selectedBranch->id)
            ->where('is_active', 1)
            ->get();

        $menuItems = MenuItem::where('branch_id', $selectedBranch->id)
            ->where('is_available', 1)
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->latest()
            ->get();

        return view('customer.menu', compact(
            'branches',
            'selectedBranch',
            'categories',
            'menuItems'
        ));
    }
}
