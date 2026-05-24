<?php

use App\Domains\Api\Common\Controllers\CommonController;
use App\Domains\Api\Common\Controllers\NotificationController;
use App\Domains\Api\Common\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [CommonController::class, 'dashboard']);
Route::get('bookings/weekly', [CommonController::class, 'weeklyBookings']);
Route::get('experts-near-you', [CommonController::class, 'expertsNearYouFilter']);
Route::get('get-professional', [CommonController::class, 'getProfessional']);
Route::get('get-all-city-list', [CommonController::class, 'getAllCityList']);
Route::get('featured-professionals', [CommonController::class, 'featuredProfessionalsWithFilter']);
Route::get('experts-near-you-autocomplete', [CommonController::class, 'expertsNearYouAutocompletebyName']);
Route::get('about-us', [CommonController::class, 'aboutUs']);
// Route::get('privacy-policy', [CommonController::class, 'privacyPolicy']);
// Route::get('term-condition', [CommonController::class, 'termCondition']);
Route::get('get-policy-document', [CommonController::class, 'getPolicyDocuments']);
Route::get('faq', [CommonController::class, 'faq']);
Route::get('professional-profile/{professionalId}', [CommonController::class, 'professionalProfile']);
Route::get('professional-portfolio/{professionalId}',[CommonController::class, 'professionalPortfolio']);
Route::get('/user', [CommonController::class, 'getAuthenticatedUser']);
Route::get('/get-professional-availability/{id}', [CommonController::class, 'getProfessionalAvailability']);
Route::get('/ticket-list', [CommonController::class, 'ticketList']);
Route::get('/ticket-detail', [CommonController::class, 'ticketDetail']);

// Notification
Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/unread-notifications', [NotificationController::class, 'unreadList']);
Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
Route::post('notifications/{id}/mark-read', [NotificationController::class, 'markAsRead']);

// Delete Account
Route::delete('/user/delete-account', [CommonController::class, 'deleteAccount']);

// Webhook
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook']);


Route::get('get-special-offers/{id?}', [CommonController::class, 'getSpecialOffers']);
Route::get('advertisements/{id?}', [CommonController::class, 'getAdvertisements']);

// Ticket Support
Route::get('/ticket-support-data', [CommonController::class, 'getTicketSupport']);
Route::post('/ticket-message', [CommonController::class, 'ticketMessage']);
?>
