<?php

use App\Domains\Admin\Service\Controllers\ServiceCategoryController;
use Illuminate\Support\Facades\Route;


Route::resource('service-categories', ServiceCategoryController::class);