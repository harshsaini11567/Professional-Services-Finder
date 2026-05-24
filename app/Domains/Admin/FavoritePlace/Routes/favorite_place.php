<?php

use App\Domains\Admin\FavoritePlace\Controllers\FavoritePlaceController;
use Illuminate\Support\Facades\Route;

Route::resource('favorite-place', FavoritePlaceController::class);