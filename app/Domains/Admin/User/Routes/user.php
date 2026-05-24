<?php

use App\Domains\Admin\User\Controllers\CustomerController;
use App\Domains\Admin\User\Controllers\ProfessionalController;
use Illuminate\Support\Facades\Route;

// Customer
Route::post('customers/change-status', [CustomerController::class, "changeStatus"])->name('customers.status');
Route::resource('customers', CustomerController::class);

// professional
Route::post('professionals/isban', [ProfessionalController::class, "isBan"])->name('professionals.isban');
Route::post('professionals/change-status', [ProfessionalController::class, "changeStatus"])->name('professionals.status');
Route::post('professionals/isapproved', [ProfessionalController::class, "isProfessionalApproved"])->name('professionals.isapproved');
Route::resource('professionals', ProfessionalController::class);

Route::post('getStates', [CustomerController::class, 'getStates'])->name('getStates');
Route::post('getCities', [CustomerController::class, 'getCities'])->name('getCities');