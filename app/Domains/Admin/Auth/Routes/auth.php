<?php

use App\Domains\Admin\Auth\Controllers\ForgotPasswordController;
use App\Domains\Admin\Auth\Controllers\LoginController;
use App\Domains\Admin\Auth\Controllers\ResetPasswordController;
use App\Domains\Admin\Scrapped\Controllers\ScrappedController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['PreventBackHistory', 'guest']], function () {
    Route::get('login', [LoginController::class, 'login'])->name('login');
    Route::post('login', [LoginController::class, 'submitLogin'])->name('login.submit');

    Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot.password');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forgot.password.submit');

    Route::get('password/reset-password', [ResetPasswordController::class, 'index'])->name('reset.password');
    Route::post('password/reset-password', [ResetPasswordController::class, 'reset'])->name('reset-new-password');

    Route::get('track-email/{uuid}', [ScrappedController::class, 'emailOpened'])->name('track.email');
    Route::get('track/android/{uuid}', [ScrappedController::class, 'isClickonAndroidLink'])->name('track.android');
    Route::get('track/ios/{uuid}', [ScrappedController::class, 'isClickonIOSLink'])->name('track.ios');

    Route::get('decline-invitation/{uuid}', [ScrappedController::class, 'declineInvitation'])->name('scrappeds.decline-invitation');

    Route::get('/invitation-status', function () {
        abort_unless(session()->has('success') || session()->has('error'), 404);
        return view('Scrapped::invitation-status');
    })->name('scrapped.invitation-status');

});

// Route::get('/users/{uuid}/delete', [LoginController::class, 'showDeletePage'])->name('users.showDeletePage');
// Route::delete('/users/{uuid}', [LoginController::class, 'deleteUser'])->name('users.delete');

Route::get('logout', [LoginController::class, 'logout'])->name('auth.logout')->middleware(['auth', 'PreventBackHistory']);