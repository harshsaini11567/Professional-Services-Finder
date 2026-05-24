<?php

use App\Domains\Admin\ReportReason\Controllers\ReportReviewController;
use Illuminate\Support\Facades\Route;


Route::resource('report-reviews', ReportReviewController::class);