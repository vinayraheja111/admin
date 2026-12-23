<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\CustomerAuthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/location/reverse', [LocationController::class, 'reverse'])->middleware('throttle:30,1');
Route::get('/home', [LocationController::class, 'home'])->middleware('throttle:30,1');
Route::get('/branches/{branchId}/categories/{categoryId}/products',[LocationController::class, 'categoryProducts'])->middleware('throttle:60,1');

Route::post('/customer/send-otp', [CustomerAuthController::class, 'sendOtp'])->middleware('throttle:5,1');
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->middleware('throttle:10,1');
