<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\State;
use App\Models\City;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with('city.state')->latest()->paginate(10);

        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $states = State::where('is_active', true)->orderBy('state_name')->get();
        return view('admin.branches.create',compact('states'));
    }

    public function store(Request $request)
    {
          $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50|unique:branches,branch_code',
            'phone' => 'required|string|max:20',
            'state_id' => 'required|exists:states,id',
            'city_id' => ['required', Rule::exists('cities', 'id')->where('state_id', $request->state_id)],
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'delivery_radius_km' => 'required|numeric|min:0.1|max:100',
            'is_active' => 'required|boolean',
            'accepting_orders' => 'required|boolean',
        ]);
        unset($validated['state_id']);
        Branch::create($validated);

        return redirect()
            ->route('admin.branches.index')
            ->with('success', 'Branch created successfully!');
    }

    public function edit(Branch $branch)
    {
        $states = State::where('is_active', true)
        ->orWhere('id', $branch->city?->state_id)
        ->orderBy('state_name')
        ->get();

        $branch->load('city');
        return view('admin.branches.edit', compact('branch','states'));
    }

   public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'branch_code')->ignore($branch->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'delivery_radius_km' => 'required|numeric|min:0.1|max:100',
            'is_active' => 'required|boolean',
            'accepting_orders' => 'required|boolean',
        ]);
        unset($validated['state_id']);
        $branch->update($validated);

        return redirect()
            ->route('admin.branches.index')
            ->with('success', 'Branch updated successfully!');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()
            ->route('admin.branches.index')
            ->with('success', 'Branch deleted successfully!');
    }
}
