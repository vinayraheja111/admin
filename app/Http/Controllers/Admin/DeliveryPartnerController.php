<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DeliveryPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\State;
use App\Models\City;

class DeliveryPartnerController extends Controller
{
    public function index()
    {
        $partners = DeliveryPartner::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.delivery-partners.index', compact('partners'));
    }

    public function create()
    {
        $states = State::where('is_active', 1)->orderBy('state_name')->get();
        return view('admin.delivery-partners.create',compact('states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'vehicle_type' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'delivery_partner',
                'is_active' => $request->boolean('is_active'),
            ]);

            DeliveryPartner::create([
                'user_id' => $user->id,
                'city_id' => $validated['city_id'],
                'vehicle_type' => $validated['vehicle_type'] ?? null,
                'vehicle_number' => $validated['vehicle_number'] ?? null,
                'is_online' => false,
                'is_available' => false,
            ]);
        });

        return redirect()->route('admin.delivery-partners.index')
            ->with('success', 'Delivery partner created successfully.');
    }

    public function edit(DeliveryPartner $delivery_partner)
    {
        $partner = $delivery_partner->load('user');
        $partner = $delivery_partner->load('user', 'city');
        $states = State::where('is_active', 1)->orderBy('state_name')->get();
        return view('admin.delivery-partners.edit', compact('partner','states'));
    }

    public function update(Request $request, DeliveryPartner $delivery_partner)
    {
        $partner = $delivery_partner->load('user');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($partner->user_id),
            ],
            'city_id' => [
                'required',
                Rule::exists('cities', 'id')->where('state_id', $request->state_id),
            ],
            'password' => 'nullable|string|min:8',
            'vehicle_type' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($validated, $request, $partner) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $request->boolean('is_active'),
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $partner->user->update($userData);

            $partner->update([
                'city_id' => $validated['city_id'],
                'vehicle_type' => $validated['vehicle_type'] ?? null,
                'vehicle_number' => $validated['vehicle_number'] ?? null,
            ]);
        });

        return redirect()->route('admin.delivery-partners.index')
            ->with('success', 'Delivery partner updated successfully.');
    }

    public function destroy(DeliveryPartner $delivery_partner)
    {
        DB::transaction(function () use ($delivery_partner) {
            $user = User::find($delivery_partner->user_id);

            $delivery_partner->delete();

            if ($user && $user->role === 'delivery_partner') {
                $user->delete();
            }
        });

        return redirect()->route('admin.delivery-partners.index')
            ->with('success', 'Delivery partner deleted successfully.');
    }
}