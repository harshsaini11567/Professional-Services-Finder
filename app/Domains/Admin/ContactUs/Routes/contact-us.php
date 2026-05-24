<?php

use App\Domains\Admin\ContactUs\Controllers\ContactUsController;

use Illuminate\Support\Facades\Route;


Route::resource('contact-us', ContactUsController::class);
