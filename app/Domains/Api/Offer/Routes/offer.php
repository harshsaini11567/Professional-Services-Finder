<?php

use App\Domains\Api\Offer\Controllers\OfferController;
use Illuminate\Support\Facades\Route;

Route::get('get-offers', [OfferController::class, 'index']);
Route::post('create-offer', [OfferController::class, 'store']);
Route::get('edit-offer/{id?}', [OfferController::class, 'edit']);
Route::post('update-offer/{id}', [OfferController::class, 'update']);
Route::post('disable-offer/{id}', [OfferController::class, 'disable']);
Route::delete('delete-offer/{id}', [OfferController::class, 'destroy']);
?>
