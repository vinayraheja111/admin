<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with('city.state')
            ->where('owner_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('owner.branches.index', compact('branches'));
    }
}