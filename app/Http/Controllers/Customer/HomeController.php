<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $branch = null;

        $branchId = session('selected_branch_id');

        if ($branchId) {
            $branch = Branch::where('id', $branchId)
                ->where('is_active', 1)
                ->where('accepting_orders', 1)
                ->first();
        }

        if (!$branch) {
            $branch = Branch::where('is_active', 1)
                ->where('accepting_orders', 1)
                ->first();

            if ($branch) {
                session(['selected_branch_id' => $branch->id]);
            }
        }

        $categories = collect();
        $popularItems = collect();

        if ($branch) {
            $categories = Category::where('branch_id', $branch->id)
                ->where('is_active', 1)
                ->take(8)
                ->get();

            $popularItems = MenuItem::where('branch_id', $branch->id)
                ->where('is_available', 1)
                ->latest()
                ->take(8)
                ->get();
        }

        return view('customer.home', compact(
            'branch',
            'categories',
            'popularItems'
        ));
    }
}