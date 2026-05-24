<?php

use App\Domains\Api\Customer\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::post('/favorite/professional/{professionalId}',[CustomerController::class,'favoriteProfessional']);
Route::get('/favorite-professional-list', [CustomerController::class, 'listFavoritesProfessional']);


?>
