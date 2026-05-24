<?php

use App\Domains\Api\ContactUs\Controllers\ContactUsController;
use Illuminate\Support\Facades\Route;

Route::post('contact-us',[ContactUsController::class,'addPost']);



?>
