<?php

use App\Domains\Admin\Plan\Controllers\PlanController;

use Illuminate\Support\Facades\Route;


// Route::resource('plans', PlanController::class);
Route::resource('plans', PlanController::class,['parameters' => ['plans' => 'plans']]);

// Route::get('/plans', [SubscriptionController::class, 'getPlans']);
// Route::get('/payment-methods', [PaymentMethodController::class, 'index']);
// Route::post('/payment-methods', [PaymentMethodController::class, 'store']);
// Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
// Route::get('/subscription/history', [SubscriptionController::class, 'history']);