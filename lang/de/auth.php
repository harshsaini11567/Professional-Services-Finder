<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentifizierungs-Sprachzeilen
    |--------------------------------------------------------------------------
    |
    | Die folgenden Sprachzeilen werden während der Authentifizierung für
    | verschiedene Nachrichten verwendet, die wir dem Benutzer anzeigen müssen.
    | Sie können diese Sprachzeilen nach den Anforderungen Ihrer Anwendung anpassen.
    |
    */

    'failed' => 'Diese Anmeldedaten stimmen nicht mit unseren Unterlagen überein.',
    'password' => 'Das angegebene Passwort ist falsch.',
    'throttle' => 'Zu viele Anmeldeversuche. Bitte versuchen Sie es in :seconds Sekunden erneut.',
    
    'messages' => [
        'account_approval'=> 'Bitte warten Sie auf die Genehmigung, um auf Ihr Konto zuzugreifen.',
        'registeration' => [
            'success'               => 'Sie haben sich erfolgreich registriert.',
            'phone_unique'          => 'Die Telefonnummer wurde bereits verwendet.',
        ],
        'login' => [
            'success'               => 'Erfolgreich angemeldet.',
            'failed'                => 'Ungültige Anmeldedaten! Bitte versuchen Sie es erneut.',
        ],
        'logout' => [
            'success'               => 'Erfolgreich abgemeldet.',
            'failed'                => 'Sie sind bereits abgemeldet.',
        ],
        'forgot_password' => [
            'success'               => 'Wir haben Ihnen eine E-Mail mit einem Link zum Zurücksetzen des Passworts gesendet. Bitte überprüfen Sie Ihr Postfach!',
            'success_update'        => 'Ihr Passwort wurde erfolgreich zurückgesetzt.',
            'otp_sent'              => 'Wir haben Ihnen eine E-Mail mit dem OTP gesendet. Bitte überprüfen Sie Ihr Postfach!',
            'validation'            => [
                'phone_number_not_found'=> 'Wir können keinen Benutzer mit dieser Telefonnummer finden.',
                'verified_phone_number' => 'Diese Telefonnummer zur Passwortzurücksetzung ist bereits verifiziert.',
                'email_not_found'       => 'Wir können keinen Benutzer mit dieser E-Mail-Adresse finden.',
                'incorrect_password'    => 'Falsches aktuelles Passwort! Bitte versuchen Sie es erneut.',
                'invalid_otp'           => 'Dieses OTP zur Passwortzurücksetzung ist ungültig.',
                'expire_otp'            => 'Dieses OTP zur Passwortzurücksetzung ist abgelaufen.',
                'verified_otp'          => 'Dieses OTP zur Passwortzurücksetzung ist verifiziert.',
                'expire_request'        => 'Diese Anfrage zur Passwortzurücksetzung ist abgelaufen.',
                'invalid_request'       => 'Diese Anfrage zur Passwortzurücksetzung ist ungültig.',
                'invalid_token_email'   => 'Ungültiger Token oder ungültige E-Mail!',
            ],
        ],
    ],

    'unauthorize'  => 'Sie sind nicht berechtigt, sich anzumelden.',

];
