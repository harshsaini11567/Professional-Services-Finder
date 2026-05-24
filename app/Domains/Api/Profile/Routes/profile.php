<?php

use App\Domains\Api\Profile\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('get-profile', [ProfileController::class, 'getProfile']);
Route::post('update-profile', [ProfileController::class, 'updateProfile']);
Route::get('get-portfolio', [ProfileController::class, 'getPortfolio']);
Route::post('update-portfolio', [ProfileController::class, 'updatePortfolio']);
Route::post('change-password', [ProfileController::class, 'changePassword']);
Route::post('change-language', [ProfileController::class, 'changeUserLanguage']);
Route::post('/professional-availability', [ProfileController::class, 'createProfessionalAvailability']);
Route::get('/get-professional-availability', [ProfileController::class, 'getProfessionalAvailability']);

?>
