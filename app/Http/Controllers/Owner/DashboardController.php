<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();

        $branches = Branch::where('owner_id', $ownerId)->get();

        $branchIds = $branches->pluck('id');

        $totalBranches = $branches->count();

        $activeBranches = $branches->where('is_active', 1)->count();

        return view('owner.dashboard', compact(
            'branches',
            'totalBranches',
            'activeBranches'
        ));
    }
}
