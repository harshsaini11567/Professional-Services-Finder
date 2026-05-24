<?php

use App\Domains\Api\Booking\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

    Route::post('/create-booking', [BookingController::class, 'createBooking']);
    // Route::get('/booking-list', [BookingController::class, 'listBookings']);
    Route::get('/booking-details/{id}', [BookingController::class, 'bookingDetails']);
    // Route::put('/update-booking/{id}', [BookingController::class, 'updateBooking']);
    // Route::delete('/delete-booking/{id}', [BookingController::class, 'deleteBooking']);
    Route::post('/change-booking-status', [BookingController::class, 'changeBookingStatus']);
    Route::get('/get-customer-requests', [BookingController::class, 'getCustomerRequests']);

    Route::get('/upcoming-bookings', [BookingController::class, 'upcomingBookings']);
    Route::get('/history-bookings', [BookingController::class, 'historyBookings']);


?>
