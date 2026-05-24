<?php

use App\Domains\Api\Auth\Controllers\ForgotPasswordController;
use App\Domains\Api\Auth\Controllers\LoginController;
use App\Domains\Api\Auth\Controllers\RegisterController;
use App\Domains\Api\Subscription\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;


Route::post('register', [RegisterController::class, 'register']);

Route::post('login', [LoginController::class, 'login']);


Route::post('forgot-password', [ForgotPasswordController::class, 'forgotPassword']);

Route::post('password/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);

Route::post('password/reset-password', [ForgotPasswordController::class, 'resetPassword']);

Route::post('logout', [LoginController::class, 'logout'])->middleware(['auth:sanctum']);


// Route::get('get-places', [RegisterController::class, 'getFavoritePlaces']);
Route::get('get-service-category', [RegisterController::class, 'getServiceCategory']);
Route::get('get-state/{id}', [RegisterController::class, 'getState']);
Route::get('get-city/{id}', [RegisterController::class, 'getCity']);

Route::post('webhook/apple', [WebhookController::class, 'handle']);