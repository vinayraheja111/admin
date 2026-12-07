<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('state')
            ->withCount('branches')
            ->latest()
            ->paginate(10);

        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        $states = State::where('is_active', true)
            ->orderBy('state_name')
            ->get();

        return view('admin.cities.create', compact('states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities', 'city_name')
                    ->where('state_id', $request->state_id),
            ],
            'is_active' => 'required|boolean',
        ]);

        City::create($validated);

        return redirect()->route('admin.cities.index')
            ->with('success', 'City created successfully!');
    }

    public function edit(City $city)
    {
        $states = State::where('is_active', true)
            ->orWhere('id', $city->state_id)
            ->orderBy('state_name')
            ->get();

        return view('admin.cities.edit', compact('city', 'states'));
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities', 'city_name')
                    ->where('state_id', $request->state_id)
                    ->ignore($city->id),
            ],
            'is_active' => 'required|boolean',
        ]);

        $city->update($validated);

        return redirect()->route('admin.cities.index')
            ->with('success', 'City updated successfully!');
    }

    public function destroy(City $city)
    {
        if (Branch::where('city_id', $city->id)->exists()) {
            return back()->with(
                'error',
                'This city cannot be deleted because branches are assigned to it.'
            );
        }

        $city->delete();

        return redirect()->route('admin.cities.index')
            ->with('success', 'City deleted successfully!');
    }

    public function getByState(State $state)
    {
        $cities = City::where('state_id', $state->id)
            ->where('is_active', true)
            ->orderBy('city_name')
            ->get(['id', 'city_name']);

        return response()->json($cities);
    }
}
