<?php

return [ 
    'user_register_welcome_mail_professional' => [
        'subject' => 'Bienvenue sur la plateforme Juste',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => "Bienvenue sur la plateforme Juste ! Nous sommes ravis de vous accueillir parmi nous. Votre demande a bien été reçue et sera prochainement examinée par notre équipe. Vous serez informé(e) dès qu’elle sera approuvée.",
            'line3' => 'Merci de nous avoir rejoints !',
        ]
    ],

    'user_register_welcome_mail_customer' => [
        'subject' => 'Bienvenue sur la plateforme Juste',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => "Bienvenue sur la plateforme Juste ! Nous sommes heureux de vous compter parmi nous. Vous pouvez désormais vous connecter et commencer à explorer les professionnels qualifiés près de chez vous pour accéder aux services dont vous avez besoin.",
            'line3' => 'Merci de nous avoir rejoints !',
        ]
    ],

    'user_register_mail_super_admin' => [
        'subject' => 'Un nouvel utilisateur s’est inscrit',
        'body' => [
            'line1' => 'Bonjour,',
            'line2' => "Un nouvel utilisateur vient de s’inscrire sur la plateforme :",
            'line3' => '<strong>Nom :</strong> :username',
            'line4' => '<strong>Email :</strong> :userEmail',
            'line5' => '<strong>Rôle :</strong> :role',
            'line6' => '<strong>Numéro de téléphone :</strong> :phone_number',
            'line7' => 'Veuillez vérifier son profil si nécessaire.',
        ]
    ],

    'user_account_deleted_customer' => [
        'subject' => 'Votre compte Juste a été supprimé',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => 'Nous souhaitons vous informer que votre compte sur la plateforme Juste a été supprimé, soit à votre demande, soit pour des raisons liées à nos politiques.',
            'line3' => 'Si cette action est une erreur ou si vous souhaitez revenir, vous pouvez créer un nouveau compte à tout moment.',
        ],
    ],

    'user_account_deleted_professional' => [
        'subject' => 'Votre compte Juste a été supprimé',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => 'Nous souhaitons vous informer que votre compte sur la plateforme Juste a été supprimé, soit à votre demande, soit pour des raisons liées à nos politiques.',
            'line3' => 'Si cette action est une erreur ou si vous souhaitez revenir, vous pouvez créer un nouveau compte à tout moment.',
        ],
    ],

    'user_account_ban_professional' => [
        'subject' => 'Votre compte professionnel a été suspendu',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => "Nous regrettons de vous informer que votre compte professionnel sur la plateforme Juste a été temporairement suspendu en raison d’une violation de nos politiques ou d’une activité inhabituelle.",
            'line3' => "Si vous pensez qu’il s’agit d’une erreur, veuillez contacter notre équipe d’assistance.",
            'line4' => "Merci de votre compréhension.",
        ]
    ],

    'user_account_unban_professional' => [
        'subject' => 'Votre compte professionnel a été réactivé',
        'body' => [
            'line1' => 'Cher/Chère :user_name,',
            'line2' => "Bonne nouvelle ! Votre compte professionnel sur la plateforme Juste a été réactivé et est à nouveau actif.",
            'line3' => "Vous pouvez maintenant vous connecter et reprendre vos activités.",
            'line4' => "Merci d’être un membre précieux de notre communauté.",
        ],
    ],

    'user_account_approved_professional' => [
        'subject' => 'Votre compte professionnel a été approuvé',
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Bonne nouvelle ! Votre compte professionnel a été approuvé.',
            'line3' => 'Vous pouvez maintenant vous connecter et commencer à proposer vos services sur la plateforme.',
        ],
    ],

    'user_account_reject_professional' => [
        'subject' => 'Votre demande de compte professionnel a été rejetée',
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Nous regrettons de vous informer que votre demande de compte professionnel a été rejetée après examen.',
            'line3' => 'Vous pouvez contacter notre support pour plus d’informations ou déposer une nouvelle demande une fois les problèmes résolus.',
        ],
    ],

    'user_account_decline_professional' => [
        'subject' => 'Votre inscription professionnelle a été refusée',
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Votre demande d’inscription en tant que professionnel a été refusée.',
            'line3' => 'Veuillez contacter notre équipe de support si vous pensez qu’il s’agit d’une erreur.',
        ],
    ],

    'ticket_support_form' => [
        'subject' => 'Nouvelle demande via le formulaire de contact',
        'body' => [
            'line1' => 'Bonjour,',
            'line2' => "Vous avez reçu un nouveau message via le formulaire de contact de votre plateforme.",
            'line3' => '<strong>Informations de l’utilisateur :</strong>',
            'line4' => '<strong>Nom :</strong> :name',
            'line5' => '<strong>Email :</strong> :email',
            'line6' => '<strong>Message :</strong>',
            'line7' => ' :messageContent',
            'line8' => 'Veuillez répondre à l’utilisateur dès que possible.'
        ]
    ],
    
    'subscription_activation_mail_master' => [
        'subject' => 'Votre abonnement a été activé',
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => "Merci d’avoir souscrit à notre plan <strong>:plan_name</strong>.",
            'line3' => '<strong>Cycle de facturation</strong> : :billing_cycle',
            'line4' => '<strong>Date de début</strong> : :start_date',
            'line5' => '<strong>Date de fin</strong> : :end_date',
            'line6' => '<strong>Montant payé</strong> : :price CHF',
            'line7' => 'Votre abonnement est maintenant actif. Profitez de toutes les fonctionnalités incluses !',
        ]
    ],

    'subscription_activation_mail_super_admin' => [
        'subject' => 'Nouvel abonnement acheté',
        'body' => [
            'line1' => 'Bonjour,',
            'line2' => "Un nouvel abonnement a été acheté par :",
            'line3' => '<strong>Nom :</strong> :user_name',
            'line4' => '<strong>Email :</strong> :user_email',
            'line5' => '<strong>Mobile :</strong> :phone_number',
            'line6' => '<strong>Nom du plan :</strong> :plan_name',
            'line7' => '<strong>Cycle de facturation :</strong> :billing_cycle',
            'line8' => '<strong>Montant payé :</strong> :price CHF',
            'line9' => '<strong>Date de début :</strong> :start_date',
            'line10' => '<strong>Date de fin :</strong> :end_date',
        ]
    ],

    'subscription_plan_deactivated_master' => [
        'subject' => 'Votre plan d’abonnement a été désactivé',
        'body' => [
            'line1' => 'Bonjour :user_name',
            'line2' => "Nous souhaitons vous informer que votre plan d’abonnement <strong>:plan_name</strong> a été désactivé par l’administrateur.",
            'line3' => 'Vous pouvez continuer à l’utiliser jusqu’au <strong>:end_date</strong>, mais il ne sera pas renouvelé automatiquement. Veuillez choisir un nouveau plan pour éviter toute interruption.',
        ]
    ],

    'subscription_plan_activated_master' => [
        'subject' => 'Bonne nouvelle ! Votre plan d’abonnement est à nouveau actif',
        'body' => [
            'line1' => 'Bonjour :user_name',
            'line2' => 'Nous sommes heureux de vous informer que votre plan d’abonnement <strong>:plan_name</strong> a été réactivé par l’administrateur.',
            'line3' => 'Si votre abonnement avait expiré, vous pouvez à nouveau acheter ce plan depuis votre tableau de bord.',
        ]
    ],

    'subscription_expire_reminder' => [
        'subject' => 'Votre abonnement expire dans :days_left jours',
        'body' => [
            'line1' => 'Bonjour :user_name',
            'line2' => 'Votre abonnement expirera dans <strong>:days_left jours</strong>.',
            'line3' => 'Détails de l’abonnement',
            'line3_a' => 'Plan :',
            'line3_b' => 'Prix :',
            'line3_c' => 'Date d’expiration :',
            'line4' => 'Veuillez renouveler votre abonnement pour éviter toute interruption de service.',
        ]
    ],

    'master_subscription_expired_renew_mail' => [
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Votre abonnement :plan_name a expiré.',
            'line3' => 'Date d\'expiration : :expiry_date',
            'line4' => 'Montant du renouvellement : :renewal_price €',
            'line5' => 'Pour continuer à profiter de nos services, veuillez renouveler votre abonnement.',
            'line6' => 'Renouvelez maintenant pour éviter toute interruption.',
            'line7' => 'Si vous avez des questions, notre équipe d’assistance est à votre disposition.',
            'line8' => 'Nous sommes ravis de continuer à vous servir.',
        ],
    ],

    'master_subscription_expired_mail' => [
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Votre abonnement a expiré.',
            'line3' => 'L’accès aux fonctionnalités de votre abonnement a été temporairement suspendu.',
            'line4' => 'Pour continuer à profiter de nos services sans interruption, veuillez renouveler votre abonnement.',
            'line5' => 'Si vous avez besoin d’assistance, notre équipe de support est à votre disposition.',
        ],
    ],

    'master_subscription_cancelled_mail' => [
        'body' => [
            'line1' => 'Bonjour :user_name,',
            'line2' => 'Votre abonnement a été annulé avec succès.',
            'line3' => 'Vous continuerez à avoir accès aux fonctionnalités de votre abonnement jusqu’à la fin de votre période de facturation en cours.',
            'line4' => 'Si vous changez d’avis, vous pouvez réactiver votre abonnement à tout moment.',
        ],
    ],
    // 'scrapped_user' => [
    //     'subject' => 'Invitation à rejoindre Juste',
    //     'body' => [
    //         // 'line1' => 'Bonjour :user_name',
    //         'line1' => 'Bonjour Utilisateur',
    //         'line2' => 'Nous sommes heureux de vous inviter à rejoindre la plateforme Juste.',
    //         'line3' => 'Votre profil a été identifié comme étant adapté à notre communauté de professionnels. Nous serions ravis de vous compter parmi nous.',
    //         'line4' => 'Vous pouvez télécharger notre application via les liens ci-dessous :',
    //         'line5' => 'Android',
    //         'line6' => 'iOS',
    //     ]
    // ],

    // 'regards'   => 'Cordialement',
    // 'project_name' => 'Juste',


   'scrapped_user' => [
    'subject' => 'Invitation à rejoindre JUSTE',
    'body' => [
        'line1'  => 'Bonjour',

        'line2'  => "Nous lançons juste.ch, une nouvelle application mobile gratuite qui aide les clients à trouver rapidement un professionnel de confiance près de chez eux — et qui vous permet de recevoir plus de demandes, simplement.",

        'line3'  => 'Ce que juste.ch peut vous apporter :',

        'line4'  => ' Visibilité locale accrue : les clients vous trouvent lorsqu’ils recherchent vos services dans votre zone',
        'line5'  => ' Plus de demandes qualifiées : devis, questions, prises de rendez-vous',
        'line6'  => ' Contact direct : vous choisissez comment être joint (appel, message, etc.)',
        'line7'  => ' Un profil qui rassure : photos, services, horaires, avis (si disponibles)',
        'line8'  => ' Gain de temps : votre profil est déjà pré-rempli',

        'line9'  => "En fait, nous avons créé un profil à votre nom sur juste.ch en utilisant des informations publiques disponibles en ligne (site web, annuaires, pages professionnelles, etc.).",

        'line10' => 'Vérifiez et activez votre profil en seulement 2 minutes :',

        'line11' => 'Accédez à votre profil',
        'line12' => 'Confirmez vos informations (activité, zone, horaires, numéro de téléphone),',
        'line13' => 'Ajoutez photos/services,',
        'line14' => 'Choisissez comment vous souhaitez être contacté.',

        'line15' => 'À propos de vos données',
        'line16' => 'Nous utilisons uniquement des informations déjà publiques et vous gardez le contrôle à tout moment (accès, rectification, suppression).',

        'line17' => 'Téléchargez l’application :',
        'line18' => 'Politique de confidentialité',

        'line19' => "Vous ne souhaitez pas apparaître sur juste.ch ?",
        'line20' => 'Aucun souci : suivez le lien de suppression.',
        'line21' => 'À bientôt sur juste.ch 😊'
    ],
],

'contact_us' => [
    'subject' => 'Nouvelle demande de contact',

    'body' => [
        'line1' => 'Bonjour',
        'line2' => 'Vous avez reçu une nouvelle demande via le formulaire de contact JUSTE.',
        'line3' => 'Ce message a été envoyé le',
        'line4' => 'à',
        'line5' => 'Informations du client :',
        'line6' => 'Nom',
        'line7' => 'Email',
        'line8' => 'Numéro de téléphone',
        'line9' => 'Message du client :',
        'line10' => 'Aucun message fourni.',
        'line11' => 'Prochaine étape :',
        'line12' => 'Vous pouvez répondre directement à cet e-mail pour répondre au client.',
        'line13' => 'Merci,',
        'line14' => 'L’équipe',
        'line15' => ''
    ]
],

'project_name' => 'JUSTE.CH',
'regards' => 'Cordialement',
'copyright' => 'Tous droits réservés par',


];
?>
