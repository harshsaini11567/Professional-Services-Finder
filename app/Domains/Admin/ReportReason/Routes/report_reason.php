<?php

use App\Domains\Admin\ReportReason\Controllers\ReportReasonController;
use Illuminate\Support\Facades\Route;


Route::resource('report-reasons', ReportReasonController::class);