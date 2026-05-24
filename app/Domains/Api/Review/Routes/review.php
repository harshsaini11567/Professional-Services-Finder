<?php

use App\Domains\Api\Review\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

    Route::post('/create-review', [ReviewController::class, 'storeReview']);
    Route::post('/update-review/{id}', [ReviewController::class, 'updateReview']);
    Route::post('/delete-review/{id}', [ReviewController::class, 'deleteReview']);
    
    Route::get('/given-reviews', [ReviewController::class, 'getGivenReviews']);
    Route::get('/get-professional-reviews', [ReviewController::class, 'getProfessionalReviews']);

    Route::post('/report-review-by-professional/{id}', [ReviewController::class, 'reportReviewByProfessional']);

?>
