<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Login page
    public function showLogin()
    {
        return view('customer.auth.login');
    }

    // Signup page
    public function showRegister()
    {
        return view('customer.auth.register');
    }

    // Customer registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);

        return redirect()
            ->route('customer.login')
            ->with('success', 'Account created successfully! Please login.');
    }

    // Customer login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Only customers can login here
            if ($user->role !== 'customer') {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Please use your respective login panel.'])
                    ->onlyInput('email');
            }

            if (!$user->is_active) {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Your account is currently inactive.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->route('customer.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    // Customer logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}