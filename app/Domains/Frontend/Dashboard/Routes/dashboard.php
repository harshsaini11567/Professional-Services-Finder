<?php

use App\Domains\Frontend\Dashboard\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
    // Profile 
    Route::get('profile', [DashboardController::class, 'showProfile'])->name('profile');
    Route::delete('delete-user/{uuid}', [DashboardController::class, 'deleteUser'])->name('delete');
});