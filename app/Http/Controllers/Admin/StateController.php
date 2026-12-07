<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StateController extends Controller
{
    public function index()
    {
        $states = State::withCount('cities')
            ->latest()
            ->paginate(10);

        return view('admin.states.index', compact('states'));
    }

    public function create()
    {
        return view('admin.states.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'state_name' => 'required|string|max:255|unique:states,state_name',
            'is_active' => 'required|boolean',
        ]);

        State::create($validated);

        return redirect()->route('admin.states.index')
            ->with('success', 'State created successfully!');
    }

    public function edit(State $state)
    {
        return view('admin.states.edit', compact('state'));
    }

    public function update(Request $request, State $state)
    {
        $validated = $request->validate([
            'state_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('states', 'state_name')->ignore($state->id),
            ],
            'is_active' => 'required|boolean',
        ]);

        $state->update($validated);

        return redirect()->route('admin.states.index')
            ->with('success', 'State updated successfully!');
    }

    public function destroy(State $state)
    {
        if ($state->cities()->exists()) {
            return back()->with(
                'error',
                'This state cannot be deleted because cities are assigned to it.'
            );
        }

        $state->delete();

        return redirect()->route('admin.states.index')
            ->with('success', 'State deleted successfully!');
    }
}
