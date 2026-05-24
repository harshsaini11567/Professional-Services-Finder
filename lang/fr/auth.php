<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Lignes de langage d'authentification
    |--------------------------------------------------------------------------
    |
    | Les lignes suivantes sont utilisées lors de l'authentification pour divers
    | messages que nous devons afficher à l'utilisateur.
    |
    */

    'failed' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
    'password' => 'Le mot de passe fourni est incorrect.',
    'throttle' => 'Trop de tentatives de connexion. Veuillez réessayer dans :seconds secondes.',
    
    'messages' => [
        'account_approval'=> "Veuillez attendre l'approbation pour accéder à votre compte.",
        'registeration' => [
            'success'      => 'Vous vous êtes enregistré avec succès.',
            'phone_unique' => 'Ce numéro de téléphone est déjà utilisé.',
        ],
        'login' => [
            'success' => 'Connexion réussie.',
            'failed'  => 'Identifiants invalides ! Veuillez réessayer.',
        ],
        'logout' => [
            'success' => 'Déconnexion réussie.',
            'failed'  => 'Vous êtes déjà déconnecté.',
        ],
        'forgot_password' => [
            'success'        => "Nous avons envoyé un e-mail avec le lien de réinitialisation du mot de passe. Veuillez vérifier votre boîte de réception !",
            'success_update' => 'Votre mot de passe a été réinitialisé avec succès.',
            'otp_sent'       => "Nous avons envoyé un e-mail avec un OTP. Veuillez vérifier votre boîte de réception !",
            'validation' => [
                'phone_number_not_found' => "Nous ne trouvons aucun utilisateur avec ce numéro de téléphone.",
                'verified_phone_number'  => 'Ce numéro de téléphone pour la réinitialisation du mot de passe est vérifié.',
                'email_not_found'        => "Nous ne trouvons aucun utilisateur avec cette adresse e-mail.",
                'incorrect_password'     => 'Mot de passe actuel incorrect ! Veuillez réessayer.',
                'invalid_otp'            => "Cet OTP de réinitialisation du mot de passe est invalide.",
                'expire_otp'             => "Cet OTP de réinitialisation du mot de passe a expiré.",
                'verified_otp'           => "Cet OTP de réinitialisation du mot de passe est vérifié.",
                'expire_request'         => "Cette demande de réinitialisation du mot de passe a expiré.",
                'invalid_request'        => "Cette demande de réinitialisation du mot de passe est invalide.",
                'invalid_token_email'    => 'Jeton ou adresse e-mail invalide !',
            ],
        ],
    ],

    'unauthorize'  => "Vous n'êtes pas autorisé à vous connecter.",

];
