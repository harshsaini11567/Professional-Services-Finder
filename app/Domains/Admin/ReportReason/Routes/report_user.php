<?php

use App\Domains\Admin\ReportReason\Controllers\ReportUserController;
use Illuminate\Support\Facades\Route;


Route::resource('report-users', ReportUserController::class);