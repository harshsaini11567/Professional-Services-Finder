<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

use Illuminate\Support\Facades\Mail;

// Route::get('/test-email', function () {
//     Mail::raw('Test from Laravel', function ($m) {
//         $m->to('manishajain.his@gmail.com') 
//         ->subject('Laravel SMTP Test');
//     });

//     return 'Email sent successfully!';
// });


/* Route::middleware(['PreventBackHistory', 'guest'])->group(function () {
    require base_path('app/Domains/Admin/Auth/Routes/auth.php');
}); */

// Auth Routes
require base_path('app/Domains/Admin/Auth/Routes/auth.php');

// Frontend Route
require base_path('app/Domains/Frontend/Auth/Routes/auth.php');

Route::middleware(['auth', 'PreventBackHistory'])
->group(function () {
    // Add more route files as needed
    require base_path('app/Domains/Admin/Dashboard/Routes/dashboard.php');
    require base_path('app/Domains/Admin/Setting/Routes/setting.php');
    require base_path('app/Domains/Admin/User/Routes/user.php');
    require base_path('app/Domains/Admin/Service/Routes/service_category.php');
    require base_path('app/Domains/Admin/Advertisement/Routes/advertisement.php');
    // require base_path('app/Domains/Admin/FavoritePlace/Routes/favorite_place.php');
    require base_path('app/Domains/Admin/Faq/Routes/faq.php');
    require base_path('app/Domains/Admin/ReportReason/Routes/report_reason.php');
    require base_path('app/Domains/Admin/ReportReason/Routes/report_user.php');
    require base_path('app/Domains/Admin/ReportReason/Routes/report_review.php');
    require base_path('app/Domains/Admin/Plan/Routes/plan.php');
    require base_path('app/Domains/Admin/Subscription/Routes/subscription.php');
    require base_path('app/Domains/Admin/Transaction/Routes/transaction.php');
    require base_path('app/Domains/Admin/Role/Routes/role.php');
    require base_path('app/Domains/Admin/Staff/Routes/staff.php');
    require base_path('app/Domains/Admin/Scrapped/Routes/scrapped.php');
    require base_path('app/Domains/Admin/Ticket/Routes/ticket.php');
    require base_path('app/Domains/Admin/ContactUs/Routes/contact-us.php');

    // Frontend
    require base_path('app/Domains/Frontend/Dashboard/Routes/dashboard.php');
});