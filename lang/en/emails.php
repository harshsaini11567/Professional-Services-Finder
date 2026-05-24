<?php

return [ 
    'user_register_welcome_mail_professional' => [
        'subject' => 'Welcome to Juste platform',
        'body' => [
            'line1' => 'Dear :user_name,',
            'line2' => "Welcome to the Juste platform! We're excited to have you join us. Your request has been received and will be reviewed by our team shortly. You’ll be notified once it’s approved.",
            'line3' => 'Thank you for joining us!',
        ]
    ],

    'user_register_welcome_mail_customer' => [
        'subject' => 'Welcome to Juste platform',
        'body' => [
            'line1' => 'Dear :user_name,',
            'line2' => "Welcome to the Juste platform! We're excited to have you on board. You can now log in and start exploring qualified professionals near you to access the services you need.",
            'line3' => 'Thank you for joining us!',
        ]
    ],

    'user_register_mail_super_admin' => [
        'subject' => 'A new user has registered',
        'body' => [
            'line1' => 'Hello,',
            'line2' => "A new user has just registered on the platform:",
            'line3' => '<strong>Name:</strong> :username',
            'line4' => '<strong>Email:</strong> :userEmail',
            'line5' => '<strong>Role:</strong> :role',
            'line6' => '<strong>Mobile Number:</strong> :phone_number',
            'line7' => 'Please review their profile if needed.',
        ]
    ],

    'user_account_deleted_customer' => [
    'subject' => 'Your Juste account has been deleted',
    'body' => [
            'line1' => 'Dear :user_name,',
            'line2' => 'We wanted to let you know that your account on the Juste platform has been deleted as per your request or due to policy reasons.',
            'line3' => 'If this was a mistake or you wish to rejoin, you can always create a new account at any time.',
        ],
    ],

    
    'user_account_deleted_professional' => [
    'subject' => 'Your Juste account has been deleted',
    'body' => [
            'line1' => 'Dear :user_name,',
            'line2' => 'We wanted to let you know that your account on the Juste platform has been deleted as per your request or due to policy reasons.',
            'line3' => 'If this was a mistake or you wish to rejoin, you can always create a new account at any time.',
        ],
    ],

    'user_account_ban_professional' => [
    'subject' => 'Your professional account has been suspended',
    'body' => [
        'line1' => 'Dear :user_name,',
        'line2' => "We regret to inform you that your professional account on the Juste platform has been temporarily suspended due to a violation of our policies or unusual activity.",
        'line3' => "If you believe this was a mistake, please contact our support team to resolve the issue.",
        'line4' => "Thank you for your understanding.",
        ]
    ],

    'user_account_unban_professional' => [
    'subject' => 'Your professional account has been reinstated',
    'body' => [
        'line1' => 'Dear :user_name,',
        'line2' => "Good news! Your professional account on the Juste platform has been reinstated and is now active again.",
        'line3' => "You can now log in and continue offering your services to customers.",
        'line4' => "Thank you for being a valued member of our community.",
        ],
    ],

    'user_account_approved_professional' => [
    'subject' => 'Your professional account has been approved',
    'body' => [
        'line1' => 'Hello :user_name,',
        'line2' => 'Good news! Your professional account has been approved.',
        'line3' => 'You can now log in and start offering your services on the platform.',
        ],
    ],

    'user_account_reject_professional' => [
        'subject' => 'Your professional account request has been rejected',
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => 'We regret to inform you that your professional account request has been rejected after review.',
            'line3' => 'You may contact our support team for further clarification or reapply once the issues are resolved.',
        ],
    ],

    'user_account_decline_professional' => [
        'subject' => 'Your professional registration has been declined',
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => 'Your professional registration request has been declined.',
            'line3' => 'Please reach out to our support team if you believe this was a mistake.',
        ],
    ],

    'ticket_support_form' => [
        'subject' => 'New Ticket Form Submission',
        'body' => [
            'line1' => 'Hello,',
            'line2' => "You have received a new message via the contact form on your platform.",
            'line3' => '<strong>User Information:</strong>',
            'line4' => '<strong>Name:</strong> :name',
            'line5' => '<strong>Email:</strong> :email',
            'line6' => '<strong>Message:</strong>',
            'line7' => ' :messageContent',
            'line8' => 'Please respond to the user as soon as possible.',
            'ticket' => '<strong>Ticket:</strong> :ticket',
        ]
    ],
    
    'subscription_activation_mail_master' => [
        'subject' => 'Your Subscription is Activated',
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => "Thank you for subscribing to our <strong>:plan_name</strong> plan.",
            'line3' => '<strong>Billing Cycle</strong>: :billing_cycle',
            'line4' => '<strong>Start Date</strong>: :start_date',
            'line5' => '<strong>End Date</strong>: :end_date',
            'line6' => '<strong>Amount Paid</strong>: :price CHF',
            'line7' => 'Your subscription is now active. Enjoy all the features included in your plan!',
        ]
    ],
    'subscription_activation_mail_super_admin' => [
        'subject' => 'New Subscription Purchased',
        'body' => [
            'line1' => 'Hello,',
            'line2' => "A new subscription has been purchased by:",
            'line3' => '<strong>Name:</strong> :user_name',
            'line4' => '<strong>Email:</strong> :user_email',
            'line5' => '<strong>Mobile:</strong> :phone_number',
            'line6' => '<strong>Plan Name:</strong> :plan_name',
            'line7' => '<strong>Billing Cycle:</strong> :billing_cycle',
            'line8' => '<strong>Amount Paid:</strong> :price CHF',
            'line9' => '<strong>Start Date:</strong> :start_date',
            'line10' => '<strong>End Date:</strong> :end_date',
        ]
    ],

    'subscription_plan_deactivated_master' => [
        'subject' => 'Your subscription plan has been deactivated',
        'body' => [
            'line1' => 'Hello :user_name',
            'line2' => "We would like to inform you that your current subscription plan <strong>:plan_name</strong> has been deactivated by the administrator.",
            'line3' => 'You can continue using the plan until <strong>:end_date</strong>, but it will not auto-renew. Please choose a new plan to continue without interruption.',
        ]
    ],

    'subscription_plan_activated_master' => [
        'subject' => 'Good news! Your subscription plan is active again',
        'body' => [
            'line1' => 'Hello :user_name',
            'line2' => 'We\'re excited to let you know that your subscription plan <strong>:plan_name</strong> has been reactivated by the administrator.',
            'line3' => 'If your subscription expired earlier, you can purchase this plan again from your dashboard.',
        ]
    ],

    'subscription_expire_reminder' => [
        'subject' => 'Your subscription expires in :days_left days',
        'body' => [
            'line1' => 'Hello :user_name',
            'line2' => 'Your subscription will expire in <strong>:days_left days</strong>.',
            'line3' => 'Plan Details',
            'line3_a' => 'Plan:',
            'line3_b' => 'Price:',
            'line3_c' => 'Expiry Date:',
            'line4' => 'Please renew your subscription to avoid service interruption.',
        ]
    ],

    'master_subscription_expired_renew_mail' => [
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => 'Your :plan_name subscription has expired.',
            'line3' => 'Expiry Date: :expiry_date',
            'line4' => 'Renewal Amount: $:renewal_price',
            'line5' => 'To continue enjoying our services, please renew your subscription.',
            'line6' => 'Renew now to avoid any interruption in your access.',
            'line7' => 'If you have any questions, feel free to contact our support team.',
            'line8' => 'We look forward to serving you again.',
        ],
    ],

    'master_subscription_expired_mail' => [
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => 'Your subscription has expired.',
            'line3' => 'As a result, access to your subscription features has been temporarily suspended.',
            'line4' => 'To continue enjoying our services without interruption, please renew your subscription.',
            'line5' => 'If you need assistance, our support team is here to help.',
        ],
    ],

    'master_subscription_cancelled_mail' => [
        'body' => [
            'line1' => 'Hello :user_name,',
            'line2' => 'Your subscription has been successfully cancelled.',
            'line3' => 'You will continue to have access to your subscription features until the end of your current billing period.',
            'line4' => 'If you change your mind, you can reactivate your subscription at any time.',
        ],
    ],
    // 'scrapped_user' => [
    //     'subject' => 'Invitation to Join the Juste',
    //     'body' => [
    //         // 'line1' => 'Hello :user_name',
    //         'line1' => 'Hello User',
    //         'line2' => 'We are pleased to invite you to join the Juste platform',
    //         'line3' => 'Your profile has been identified as a suitable professional for our community, and we would be happy to have you onboard.',
    //         'line4' => 'You can download our app using the links below:',
    //         'line5' => 'Android',
    //         'line6' => 'iOS',
    //     ]
    // ],

    // 'regards'   => 'Regards',
    // 'project_name' => 'Juste',


'scrapped_user' => [
    'subject' => 'Invitation to Join JUSTE',
    'body' => [
        'line1'  => 'Hello',

        'line2'  => "We're launching juste.ch, a new free mobile app that helps customers quickly find a trusted professional near them — and allows you to receive more inquiries, simply.",

        'line3'  => 'What juste.ch can do for you:',

        'line4'  => ' Increased local visibility: customers find you when they search for your services in your area',
        'line5'  => ' More qualified leads: quotes, questions, appointments',
        'line6'  => ' Direct contact: you choose how to be reached (call, message, etc.)',
        'line7'  => ' A reassuring profile: photos, services, hours, reviews (if available)',
        'line8'  => ' Save time: your profile is already pre-filled',

        'line9'  => "In fact, we've created a profile in your name on juste.ch using publicly available information online (website, directories, business pages, etc.).",

        'line10' => 'Check and activate your profile in just 2 minutes:',

        'line11' => 'Access your profile',
        'line12' => 'Confirm your information (activity, area, hours, phone number),',
        'line13' => 'Add photos/services,',
        'line14' => 'Choose how you would like to be contacted.',

        'line15' => 'About your data',
        'line16' => 'We only use information that is already public, and you retain control at all times (access, correction, deletion).',

        'line17' => 'Download the app:',
        'line18' => 'Privacy Policy',

        'line19' => "Don't want to appear on juste.ch?",
        'line20' => 'No problem: follow the removal link.',
        'line21' => 'See you soon on juste.ch 😊'
    ],
],
'contact_us' => [
    'subject' => 'New Contact Us Inquiry',

    'body' => [
        'line1' => 'Hi',
        'line2' => 'You have received a new inquiry from the JUSTE Contact Us form.',
        'line3' => 'This message was submitted on',
        'line4' => 'at',
        'line5' => 'Customer Information:',
        'line6' => 'Name',
        'line7' => 'Email',
        'line8' => 'Phone Number',
        'line9' => 'Customer Message:',
        'line10' => 'No message provided.',
        'line11' => 'Next Step:',
        'line12' => 'You can reply directly to this email to respond to the customer inquiry.',
        'line13' => 'Thank you,',
        'line14' => 'The',
        'line15' => 'Team'
    ]
],


'project_name' => 'JUSTE.CH',
'regards' => 'Best regards',
'copyright' => 'All copyrights reserved by',






];
?>