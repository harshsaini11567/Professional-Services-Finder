<?php

use App\Domains\Admin\Advertisement\Controllers\AdvertisementController;
use Illuminate\Support\Facades\Route;


Route::resource('advertisements', AdvertisementController::class);