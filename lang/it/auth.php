<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Righe di Linguaggio per l'Autenticazione
    |--------------------------------------------------------------------------
    |
    | Le seguenti righe di linguaggio vengono utilizzate durante
    | l'autenticazione per vari messaggi che dobbiamo mostrare all'utente.
    | Sei libero di modificare queste righe secondo le esigenze della tua
    | applicazione.
    |
    */

    'failed' => 'Queste credenziali non corrispondono ai nostri record.',
    'password' => 'La password fornita non è corretta.',
    'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
    
    'messages' => [
        'account_approval' => 'Attendere l’approvazione per accedere al proprio account.',
        'registeration' => [
            'success' => 'Registrazione avvenuta con successo.',
            'phone_unique' => 'Il numero di telefono è già stato utilizzato.',
        ],
        'login' => [
            'success' => 'Accesso effettuato con successo.',
            'failed' => 'Credenziali non valide! Riprova.',
        ],
        'logout' => [
            'success' => 'Disconnessione effettuata con successo.',
            'failed' => 'Sei già disconnesso.',
        ],
        'forgot_password' => [
            'success' => 'Abbiamo inviato un’e-mail con il link per reimpostare la password. Controlla la tua casella di posta!',
            'success_update' => 'La tua password è stata reimpostata con successo.',
            'otp_sent' => 'Abbiamo inviato un’e-mail con l’OTP. Controlla la tua casella di posta!',
            'validation' => [
                'phone_number_not_found' => 'Non riusciamo a trovare un utente con quel numero di telefono.',
                'verified_phone_number' => 'Questo numero di telefono per la reimpostazione della password è già verificato.',
                'email_not_found' => 'Non riusciamo a trovare un utente con quell’indirizzo e-mail.',
                'incorrect_password' => 'Password corrente errata! Riprova.',
                'invalid_otp' => 'Questo OTP per la reimpostazione della password non è valido.',
                'expire_otp' => 'Questo OTP per la reimpostazione della password è scaduto.',
                'verified_otp' => 'Questo OTP per la reimpostazione della password è stato verificato.',
                'expire_request' => 'Questa richiesta di reimpostazione della password è scaduta.',
                'invalid_request' => 'Questa richiesta di reimpostazione della password non è valida.',
                'invalid_token_email' => 'Token o email non validi!',
            ],
        ],
    ],

    'unauthorize' => 'Non sei autorizzato ad accedere.',

];
