<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CustomerOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    // SEND DUMMY OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
        ]);

        if (!env('DUMMY_OTP_ENABLED', false)) {
            return response()->json([
                'status' => false,
                'message' => 'Dummy OTP is disabled.',
            ], 403);
        }

        $user = User::where('phone', $request->phone)->first();

        // Existing number must belong to a customer
        if ($user && $user->role !== 'customer') {
            return response()->json([
                'status' => false,
                'message' => 'This mobile number cannot be used for customer login.',
            ], 403);
        }

        // New customer must provide name
        if (!$user && !$request->filled('name')) {
            return response()->json([
                'status' => false,
                'message' => 'Name is required for new customer registration.',
            ], 422);
        }

        if (!$user && mb_strlen($request->name) > 255) {
            return response()->json([
                'status' => false,
                'message' => 'Name cannot exceed 255 characters.',
            ], 422);
        }

        if ($user && !$user->is_active) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive.',
            ], 403);
        }

        $otp = env('DUMMY_OTP', '123456');

        CustomerOtp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'OTP generated successfully.',
            'data' => [
                'phone' => $request->phone,
                'expires_in' => 300,
                'debug_otp' => $otp,
            ],
        ]);
    }

    // VERIFY OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|digits:6',
        ]);

        $otpRecord = CustomerOtp::where(
            'phone',
            $request->phone
        )->first();

        if (!$otpRecord) {
            return response()->json([
                'status' => false,
                'message' => 'Please request OTP first.',
            ], 404);
        }

        if ($otpRecord->expires_at->isPast()) {
            $otpRecord->delete();

            return response()->json([
                'status' => false,
                'message' => 'OTP has expired. Please request a new OTP.',
            ], 422);
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->delete();

            return response()->json([
                'status' => false,
                'message' => 'Too many incorrect attempts. Request a new OTP.',
            ], 429);
        }

        $otpRecord->increment('attempts');

        if (!Hash::check($request->otp, $otpRecord->otp)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.',
            ], 422);
        }

        // Find existing customer
        $user = User::where('phone', $request->phone)->first();

        if ($user && $user->role !== 'customer') {
            return response()->json([
                'status' => false,
                'message' => 'Invalid customer account.',
            ], 403);
        }

        if ($user && !$user->is_active) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive.',
            ], 403);
        }

        // Create new customer if not registered
        if (!$user) {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->phone . '@customer.sherudhaba.local',
                'phone' => $request->phone,
                'password' => Str::random(40),
                'role' => 'customer',
                'is_active' => 1,
            ]);
        }

        // Generate Sanctum token
        $token = $user->createToken('mobile-app')->plainTextToken;

        $otpRecord->delete();

        return response()->json([
            'status' => true,
            'message' => 'Login successful.',
            'data' => [
                'token' => $token,
                'user' => $user,
            ],
        ]);
    }
}
