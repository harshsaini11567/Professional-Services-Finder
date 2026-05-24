<?php

use App\Domains\Admin\Scrapped\Controllers\ScrappedController;
use Illuminate\Support\Facades\Route;

// Route::get('scrappeds/import-scrapped-users', [ScrappedController::class, 'importScrappedUsers'])->name('scrappeds.import-users');
Route::resource('scrappeds', ScrappedController::class);
Route::post('scrappeds/import-users', [ScrappedController::class, 'importScrapped'])->name('scrappeds.import');
Route::post('scrappeds/{uuid}/resend', [ScrappedController::class, 'resendMail'])->name('scrappeds.send');

// Route::get('decline-invitation/{uuid}', [ScrappedController::class, 'declineInvitation'])->name('scrappeds.decline-invitation');

// Route::get('/invitation-status', function () {
//     abort_unless(session()->has('success') || session()->has('error'), 404);
//     return view('Scrapped::invitation-status');
// })->name('scrapped.invitation-status');
