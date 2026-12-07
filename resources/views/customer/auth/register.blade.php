
@extends('layouts.customer-auth')

@section('title', 'Create Account')

@section('content')

<h2 class="auth-heading">Join the food family! 🍽️</h2>
<p class="auth-subtitle">Create your account and get delicious food delivered.</p>

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('customer.register.store') }}" method="POST">
    @csrf

    <label class="form-label">Full Name</label>
    <div class="input-group-custom">
        <i class="bi bi-person"></i>
        <input type="text" name="name" value="{{ old('name') }}"
               placeholder="Enter your full name" required>
    </div>

    <label class="form-label">Email Address</label>
    <div class="input-group-custom">
        <i class="bi bi-envelope"></i>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="Enter your email" required>
    </div>

    <label class="form-label">Password</label>
    <div class="input-group-custom">
        <i class="bi bi-lock"></i>
        <input type="password" name="password"
               placeholder="Create a password" required>
    </div>

    <label class="form-label">Confirm Password</label>
    <div class="input-group-custom">
        <i class="bi bi-shield-lock"></i>
        <input type="password" name="password_confirmation"
               placeholder="Confirm your password" required>
    </div>

    <button type="submit" class="auth-btn">
        Create My Account <i class="bi bi-arrow-right ms-2"></i>
    </button>
</form>

<div class="auth-switch">
    Already have an account?
    <a href="{{ route('customer.login') }}">Login here</a>
</div>

@endsection
