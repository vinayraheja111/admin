<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'restaurant_owner')
            ->with('branches')
            ->latest()
            ->paginate(10);

        return view('admin.owners.index', compact('owners'));
    }

    public function create()
    {
         $branches = Branch::where('is_active', true)
            ->whereNull('owner_id')
            ->get();

        return view('admin.owners.create', compact('branches'));
    }

    public function store(Request $request)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'is_active' => 'required|boolean',
            'branch_ids' => 'nullable|array',
            'branch_ids.*' => 'exists:branches,id',
        ]);

        $branchIds = $validated['branch_ids'] ?? [];

        // Check that selected branches are not assigned to another owner
        $availableCount = Branch::whereIn('id', $branchIds)
            ->whereNull('owner_id')
            ->count();

        if ($availableCount !== count($branchIds)) {
            return back()->withErrors([
                'branch_ids' => 'One or more selected branches are already assigned.'
            ])->withInput();
        }

        $owner = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'restaurant_owner',
            'is_active' => $validated['is_active'],
        ]);

        Branch::whereIn('id', $branchIds)->update([
            'owner_id' => $owner->id
        ]);

        return redirect()->route('admin.owners.index')
            ->with('success', 'Restaurant owner created successfully!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(User $owner)
    {
        abort_unless($owner->role === 'restaurant_owner', 404);

        $branches = Branch::where('is_active', true)
            ->where(function ($query) use ($owner) {
                $query->whereNull('owner_id')
                    ->orWhere('owner_id', $owner->id);
            })
            ->get();

        $owner->load('branches');

        return view('admin.owners.edit', compact('owner', 'branches'));
    }

     public function update(Request $request, User $owner)
    {
        abort_unless($owner->role === 'restaurant_owner', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($owner->id),
            ],
            'password' => 'nullable|string|min:8',
            'is_active' => 'required|boolean',
            'branch_ids' => 'nullable|array',
            'branch_ids.*' => 'exists:branches,id',
        ]);

        $branchIds = $validated['branch_ids'] ?? [];

        $availableCount = Branch::whereIn('id', $branchIds)
            ->where(function ($query) use ($owner) {
                $query->whereNull('owner_id')
                    ->orWhere('owner_id', $owner->id);
            })
            ->count();

        if ($availableCount !== count($branchIds)) {
            return back()->withErrors([
                'branch_ids' => 'One or more selected branches are already assigned.'
            ])->withInput();
        }

        $owner->name = $validated['name'];
        $owner->email = $validated['email'];
        $owner->is_active = $validated['is_active'];

        if (!empty($validated['password'])) {
            $owner->password = Hash::make($validated['password']);
        }

        $owner->save();

        // Remove previous branch assignments
        Branch::where('owner_id', $owner->id)
            ->update(['owner_id' => null]);

        // Assign newly selected branches
        Branch::whereIn('id', $branchIds)
            ->update(['owner_id' => $owner->id]);

        return redirect()->route('admin.owners.index')
            ->with('success', 'Restaurant owner updated successfully!');
    }

    public function destroy(User $owner)
    {
        abort_unless($owner->role === 'restaurant_owner', 404);

        // Unassign branches before deleting owner
        Branch::where('owner_id', $owner->id)
            ->update(['owner_id' => null]);

        $owner->delete();

        return redirect()->route('admin.owners.index')
            ->with('success', 'Restaurant owner deleted successfully!');
    }
}
