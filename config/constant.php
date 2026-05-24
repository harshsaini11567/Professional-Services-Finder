<?php

return [
    'default' => [
        'logo' => 'default/logo.png',
        'auth_logo' => 'default/auth_logo.png',
        'favicon' => 'default/favicon.png',
        'no_image' => 'default/no-image.jpg',
        'staff-image' => 'default/staff-img.png',
        'building-image' => 'default/building-image.png',
        'help_pdf' => 'default/help_pdf.pdf',
        'user_icon' => 'default/user-icon.svg',
        'datatable_loader' => 'default/datatable_loader.gif',
        'group_icon' => 'images/groupIcon.svg',
        // 'firebase_json_file' => storage_path('app/firebase-auth.json'),
        'firebase_json_file' => storage_path('app/firebase/firebase_credentials.json'),
        'page_loader' => 'default/page-loader.gif',
        'site_about' => 'default/about-us.pdf',
        'site_privacy_policy' => 'default/privacy-policy.pdf',
        'site_term_and_condition' => 'default/terms-and-conditions.pdf',
        'ios_app_link_here' => 'https://www.apple.com/in/app-store/',
        'android_app_link_here' => 'https://play.google.com/store',
    ],
    'profile_max_size' => 5120,
    'profile_max_size_in_mb' => '5MB',

    'role_types' =>['super_admin', 'admin', 'app'],

    'roles' => [
        'super_admin' => 1,
        'professional' => 2,
        'customer' => 3
    ],
    
    'user_type' => [
        'professional' => 'Professional',
        'customer' => 'Customer'
    ],

    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive'
    ],

    'booking_status' => [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'canceled' => 'Canceled'
    ],

    'scrapped_user_status' => [
        'pending' => 'Pending',
        'registered' => 'Registered'
    ],

    'mail_status' => [
        '0' => 'No',
        '1' => 'Yes',
    ],

    'date_format' => [
        'date' => 'd M Y',
        'time' => 'H:i',
        'date_time' => 'd M Y, H:i'
    ],

    'search_date_format' => [
        'date' => '%d %b %Y',
        'time' => '%H:%i',
        'date_time' => '%d %b %Y, %H:%i'
    ],

    'js_date_format' => [
        'date' => 'dd M yyyy',
        'time' => 'HH:ii',
        'date_time' => 'dd M yyyy, HH:ii'
    ],

    'frontend_date_format' => [
        'date' => 'd M Y',
        'time' => 'H:i',
        'date_time' => 'd M Y, H:i'
    ],

    'languages' => [
        'en' => 'English',
        'fr' => 'French',
        'de' => 'German',
        'it' => 'Italian',
    ],
    'price_type' => [
        'hourly' => 'Hourly',
        'daily' => 'Daily',
    ],
    'gender' => [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other'
    ] ,
    'currency'=>'CHF',
    'default_time_slot'=> [
    'sunday'    => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'monday'    => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'tuesday'   => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'wednesday' => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'thursday'  => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'friday'    => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    'saturday'  => ['status' => 'on', 'start_time' => '08:00 AM', 'end_time' => '06:00 PM'],
    ],
    'subscription_status' => [
        'active' => 'Active', 
        'expired' => 'Expired',
        'cancelled' => 'Cancelled',
        'active_cancelled' => 'Active until Expire',
        'in_grace' => 'Active (Payment issue)'
    ],
    'plan_billing_cycle' => [
        'monthly'   => 'Monthly',
        'yearly'    => 'Yearly'
    ],
    'payment_status'    => [
        'success' => 'Success',
        'pending' => 'Pending',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
    ],
    'api_page_limit' => [
        'message' => 30,
        'conversation' => 20,
        'notification' => 15,
    ],
    'brand_icons' => [
        'VISA'       => 'default/visa.png',
        'MASTER' => 'default/mastercard.png'
    ],
    'ticket_status' => [
        'open' => 'Open',
        'closed' => 'Closed',
    ],

    'min_featured' => 6,
    'max_featured' => 8,
];
