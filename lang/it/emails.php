<?php

return [ 
    'user_register_welcome_mail_professional' => [
        'subject' => 'Benvenuto sulla piattaforma Juste',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => "Benvenuto sulla piattaforma Juste! Siamo entusiasti di averti con noi. La tua richiesta è stata ricevuta e verrà presto esaminata dal nostro team. Verrai avvisato/a una volta approvata.",
            'line3' => 'Grazie per esserti unito/a a noi!',
        ]
    ],

    'user_register_welcome_mail_customer' => [
        'subject' => 'Benvenuto sulla piattaforma Juste',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => "Benvenuto sulla piattaforma Juste! Siamo felici di averti con noi. Ora puoi accedere e iniziare a esplorare i professionisti qualificati vicino a te per trovare i servizi di cui hai bisogno.",
            'line3' => 'Grazie per esserti unito/a a noi!',
        ]
    ],

    'user_register_mail_super_admin' => [
        'subject' => 'Un nuovo utente si è registrato',
        'body' => [
            'line1' => 'Ciao,',
            'line2' => "Un nuovo utente si è appena registrato sulla piattaforma:",
            'line3' => '<strong>Nome:</strong> :username',
            'line4' => '<strong>Email:</strong> :userEmail',
            'line5' => '<strong>Ruolo:</strong> :role',
            'line6' => '<strong>Numero di telefono:</strong> :phone_number',
            'line7' => 'Si prega di verificare il suo profilo se necessario.',
        ]
    ],

    'user_account_deleted_customer' => [
        'subject' => 'Il tuo account Juste è stato eliminato',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => 'Ti informiamo che il tuo account sulla piattaforma Juste è stato eliminato, su tua richiesta o per motivi legati alle nostre politiche.',
            'line3' => 'Se si è trattato di un errore o desideri tornare, puoi creare un nuovo account in qualsiasi momento.',
        ],
    ],

    'user_account_deleted_professional' => [
        'subject' => 'Il tuo account Juste è stato eliminato',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => 'Ti informiamo che il tuo account sulla piattaforma Juste è stato eliminato, su tua richiesta o per motivi legati alle nostre politiche.',
            'line3' => 'Se si è trattato di un errore o desideri tornare, puoi creare un nuovo account in qualsiasi momento.',
        ],
    ],

    'user_account_ban_professional' => [
        'subject' => 'Il tuo account professionale è stato sospeso',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => "Siamo spiacenti di informarti che il tuo account professionale sulla piattaforma Juste è stato temporaneamente sospeso a causa di una violazione delle nostre politiche o di un'attività insolita.",
            'line3' => "Se ritieni che si tratti di un errore, contatta il nostro team di supporto.",
            'line4' => "Grazie per la tua comprensione.",
        ]
    ],

    'user_account_unban_professional' => [
        'subject' => 'Il tuo account professionale è stato riattivato',
        'body' => [
            'line1' => 'Caro/Cara :user_name,',
            'line2' => "Buone notizie! Il tuo account professionale sulla piattaforma Juste è stato riattivato ed è nuovamente attivo.",
            'line3' => "Ora puoi accedere e continuare a offrire i tuoi servizi.",
            'line4' => "Grazie per far parte della nostra community.",
        ],
    ],

    'user_account_approved_professional' => [
        'subject' => 'Il tuo account professionale è stato approvato',
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'Buone notizie! Il tuo account professionale è stato approvato.',
            'line3' => 'Ora puoi accedere e iniziare a offrire i tuoi servizi sulla piattaforma.',
        ],
    ],

    'user_account_reject_professional' => [
        'subject' => 'La tua richiesta di account professionale è stata respinta',
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'Siamo spiacenti di informarti che la tua richiesta di account professionale è stata respinta dopo la revisione.',
            'line3' => 'Puoi contattare il nostro supporto per ulteriori chiarimenti o ripresentare una nuova richiesta una volta risolti i problemi.',
        ],
    ],

    'user_account_decline_professional' => [
        'subject' => 'La tua registrazione professionale è stata rifiutata',
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'La tua richiesta di registrazione come professionista è stata rifiutata.',
            'line3' => 'Contatta il nostro supporto se ritieni che si tratti di un errore.',
        ],
    ],

    'ticket_support_form' => [
        'subject' => 'Nuovo messaggio dal modulo di contatto',
        'body' => [
            'line1' => 'Ciao,',
            'line2' => "Hai ricevuto un nuovo messaggio tramite il modulo di contatto della tua piattaforma.",
            'line3' => '<strong>Informazioni utente:</strong>',
            'line4' => '<strong>Nome:</strong> :name',
            'line5' => '<strong>Email:</strong> :email',
            'line6' => '<strong>Messaggio:</strong>',
            'line7' => ' :messageContent',
            'line8' => 'Si prega di rispondere all’utente il prima possibile.'
        ]
    ],

    'subscription_activation_mail_master' => [
        'subject' => 'Il tuo abbonamento è attivo',
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => "Grazie per aver sottoscritto il nostro piano <strong>:plan_name</strong>.",
            'line3' => '<strong>Ciclo di fatturazione</strong>: :billing_cycle',
            'line4' => '<strong>Data di inizio</strong>: :start_date',
            'line5' => '<strong>Data di fine</strong>: :end_date',
            'line6' => '<strong>Importo pagato</strong>: :price CHF',
            'line7' => 'Il tuo abbonamento è ora attivo. Goditi tutte le funzionalità incluse!',
        ]
    ],

    'subscription_activation_mail_super_admin' => [
        'subject' => 'Nuovo abbonamento acquistato',
        'body' => [
            'line1' => 'Ciao,',
            'line2' => "È stato acquistato un nuovo abbonamento da:",
            'line3' => '<strong>Nome:</strong> :user_name',
            'line4' => '<strong>Email:</strong> :user_email',
            'line5' => '<strong>Mobile:</strong> :phone_number',
            'line6' => '<strong>Nome del piano:</strong> :plan_name',
            'line7' => '<strong>Ciclo di fatturazione:</strong> :billing_cycle',
            'line8' => '<strong>Importo pagato:</strong> :price CHF',
            'line9' => '<strong>Data di inizio:</strong> :start_date',
            'line10' => '<strong>Data di fine:</strong> :end_date',
        ]
    ],

    'subscription_plan_deactivated_master' => [
        'subject' => 'Il tuo piano di abbonamento è stato disattivato',
        'body' => [
            'line1' => 'Ciao :user_name',
            'line2' => "Ti informiamo che il tuo attuale piano di abbonamento <strong>:plan_name</strong> è stato disattivato dall’amministratore.",
            'line3' => 'Puoi continuare a utilizzarlo fino al <strong>:end_date</strong>, ma non si rinnoverà automaticamente. Si prega di scegliere un nuovo piano per evitare interruzioni.',
        ]
    ],

    'subscription_plan_activated_master' => [
        'subject' => 'Buone notizie! Il tuo piano di abbonamento è di nuovo attivo',
        'body' => [
            'line1' => 'Ciao :user_name',
            'line2' => 'Siamo lieti di informarti che il tuo piano di abbonamento <strong>:plan_name</strong> è stato riattivato dall’amministratore.',
            'line3' => 'Se il tuo abbonamento era scaduto, ora puoi riacquistare questo piano dal tuo dashboard.',
        ]
    ],

    'subscription_expire_reminder' => [
        'subject' => 'Il tuo abbonamento scade tra :days_left giorni',
        'body' => [
            'line1' => 'Ciao :user_name',
            'line2' => 'Il tuo abbonamento scadrà tra <strong>:days_left giorni</strong>.',
            'line3' => 'Dettagli del piano',
            'line3_a' => 'Piano:',
            'line3_b' => 'Prezzo:',
            'line3_c' => 'Data di scadenza:',
            'line4' => 'Rinnova il tuo abbonamento per evitare l\'interruzione del servizio.',
        ]
    ],

    'master_subscription_expired_renew_mail' => [
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'Il tuo abbonamento :plan_name è scaduto.',
            'line3' => 'Data di scadenza: :expiry_date',
            'line4' => 'Importo rinnovo: € :renewal_price',
            'line5' => 'Per continuare a usufruire dei nostri servizi, rinnova il tuo abbonamento.',
            'line6' => 'Rinnova ora per evitare interruzioni.',
            'line7' => 'Per qualsiasi domanda, contatta il nostro team di supporto.',
            'line8' => 'Siamo felici di continuare a servirti.',
        ],
    ],

    'master_subscription_expired_mail' => [
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'Il tuo abbonamento è scaduto.',
            'line3' => 'L’accesso alle funzionalità del tuo abbonamento è stato temporaneamente sospeso.',
            'line4' => 'Per continuare a utilizzare i nostri servizi senza interruzioni, rinnova il tuo abbonamento.',
            'line5' => 'Per qualsiasi assistenza, il nostro team di supporto è a tua disposizione.',
        ],
    ],

    'master_subscription_cancelled_mail' => [
        'body' => [
            'line1' => 'Ciao :user_name,',
            'line2' => 'Il tuo abbonamento è stato annullato con successo.',
            'line3' => 'Potrai continuare ad accedere alle funzionalità del tuo abbonamento fino alla fine dell’attuale periodo di fatturazione.',
            'line4' => 'Se cambi idea, puoi riattivare il tuo abbonamento in qualsiasi momento.',
        ],
    ],
    // 'scrapped_user' => [
    //     'subject' => 'Invito a unirti a Juste',
    //     'body' => [
    //         // 'line1' => 'Ciao :user_name',
    //         'line1' => 'Ciao Utente',
    //         'line2' => 'Siamo lieti di invitarti a unirti alla piattaforma Juste.',
    //         'line3' => 'Il tuo profilo è stato identificato come idoneo per la nostra community di professionisti. Saremmo felici di averti con noi.',
    //         'line4' => 'Puoi scaricare la nostra app tramite i link qui sotto:',
    //         'line5' => 'Android',
    //         'line6' => 'iOS',
    //     ]
    // ],

    // 'regards'   => 'Cordiali saluti',
    // 'project_name' => 'Juste',

    'scrapped_user' => [
        'subject' => 'Invito a unirti a JUSTE',
        'body' => [
            'line1'  => 'Buongiorno',

            'line2'  => "Stiamo lanciando juste.ch, una nuova applicazione mobile gratuita che aiuta i clienti a trovare rapidamente un professionista di fiducia vicino a casa loro — e che ti permette di ricevere più richieste, semplicemente.",

            'line3'  => 'Cosa può offrirti juste.ch:',

            'line4'  => ' Maggiore visibilità locale: i clienti ti trovano quando cercano i tuoi servizi nella tua zona',
            'line5'  => ' Più richieste qualificate: preventivi, domande, appuntamenti',
            'line6'  => ' Contatto diretto: scegli tu come essere contattato (telefonata, messaggio, ecc.)',
            'line7'  => ' Un profilo rassicurante: foto, servizi, orari, recensioni (se disponibili)',
            'line8'  => ' Risparmio di tempo: il tuo profilo è già precompilato',

            'line9'  => "Infatti, abbiamo creato un profilo a tuo nome su juste.ch utilizzando informazioni pubbliche disponibili online (sito web, elenchi, pagine professionali, ecc.).",

            'line10' => 'Verifica e attiva il tuo profilo in soli 2 minuti:',

            'line11' => 'Accedi al tuo profilo',
            'line12' => 'Conferma le tue informazioni (attività, zona, orari, numero di telefono),',
            'line13' => 'Aggiungi foto/servizi,',
            'line14' => 'Scegli come desideri essere contattato.',

            'line15' => 'Informazioni sui tuoi dati',
            'line16' => 'Utilizziamo solo informazioni già pubbliche e mantieni il controllo in ogni momento (accesso, rettifica, cancellazione).',

            'line17' => "Scarica l'app:",
            'line18' => 'Informativa sulla privacy',

            'line19' => "Non desideri apparire su juste.ch?",
            'line20' => 'Nessun problema: segui il link per la cancellazione.',
            'line21' => 'A presto su juste.ch 😊'
        ],
    ],
    'contact_us' => [
        'subject' => 'Nuova richiesta di contatto',

        'body' => [
            'line1' => 'Ciao',
            'line2' => 'Hai ricevuto una nuova richiesta dal modulo di contatto JUSTE.',
            'line3' => 'Questo messaggio è stato inviato il',
            'line4' => 'alle',
            'line5' => 'Informazioni cliente:',
            'line6' => 'Nome',
            'line7' => 'Email',
            'line8' => 'Numero di telefono',
            'line9' => 'Messaggio del cliente:',
            'line10' => 'Nessun messaggio fornito.',
            'line11' => 'Passo successivo:',
            'line12' => 'Puoi rispondere direttamente a questa email per contattare il cliente.',
            'line13' => 'Grazie,',
            'line14' => 'Il team',
            'line15' => ''
        ]
    ],

    'project_name' => 'JUSTE.CH',
    'regards' => 'Cordiali saluti',
    'copyright' => 'Tutti i diritti riservati da',


];
?>
