<?php

use App\Domains\Frontend\Auth\Controllers\ForgotPasswordController;
use App\Domains\Frontend\Auth\Controllers\LoginController;
use App\Domains\Frontend\Auth\Controllers\ResetPasswordController;
use App\Domains\Frontend\Scrapped\Controllers\ScrappedController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['PreventBackHistory', 'guest'], 'prefix' => 'user', 'as' => 'user.'], function () {
    Route::get('login', [LoginController::class, 'login'])->name('user_login');
    Route::post('login', [LoginController::class, 'submitLogin'])->name('user_login.submit');

    Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot.password');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forgot.password.submit');

    Route::get('password/reset-password', [ResetPasswordController::class, 'index'])->name('reset.password');
    Route::post('password/reset-password', [ResetPasswordController::class, 'reset'])->name('reset-new-password');
});

// Route::get('/users/{uuid}/delete', [LoginController::class, 'showDeletePage'])->name('users.showDeletePage');
// Route::delete('/users/{uuid}', [LoginController::class, 'deleteUser'])->name('users.delete');

Route::get('user_logout', [LoginController::class, 'logout'])->name('auth.user_logout')->middleware(['auth', 'PreventBackHistory']);