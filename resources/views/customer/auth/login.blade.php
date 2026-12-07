
@extends('layouts.customer-auth')

@section('title', 'Customer Login')

@section('content')

<h2 class="auth-heading">Welcome back! 👋</h2>
<p class="auth-subtitle">Login to order your favourite food.</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('login.submit') }}" method="POST">
    @csrf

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
               placeholder="Enter your password" required>
    </div>

    <button type="submit" class="auth-btn">
        Login to Your Account <i class="bi bi-arrow-right ms-2"></i>
    </button>
</form>

<div class="auth-switch">
    New to Dhaba Express?
    <a href="{{ route('customer.register') }}">Create an account</a>
</div>

@endsection
