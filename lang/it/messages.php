<?php

return [

    'crud'=>[
        'add_record'    => 'Aggiunto con successo!',
        'update_record' => 'Aggiornato con successo!',
        'delete_record' => 'Questo record è stato eliminato con successo!',
        'restore_record'=> 'Questo record è stato ripristinato con successo!',
        'merge_record'  => 'Questo record è stato unito con successo!',
        'approve_record'=> 'Record approvato con successo!',
        'status_update' => 'Stato aggiornato con successo!',

        'subscription_plan_taken' => 'Il piano di abbonamento non può essere eliminato perché è già utilizzato dagli utenti.',

        'profile' => [
            'remove_image' => 'Immagine del profilo rimossa con successo',
            'remove_image_not_found' => 'Immagine del profilo non trovata',
            'onceClickedRecordDeleted' => 'Vuoi davvero rimuovere l’immagine del profilo?'
        ]
    ],

    'account_deactivate' => 'Il tuo account è stato disattivato.',
    'access_denied'      => 'Accesso negato. Non sei autorizzato a effettuare il login qui.',
    'account_ban'        => 'Il tuo account è stato bloccato. Contatta l’amministratore.',
    'account_approval'   => 'Il tuo account non è approvato. Attendi l’approvazione dell’amministratore.',

    'unable_to_add_blank_field' => 'Spiacente, impossibile aggiungere un campo vuoto in',
    'data_already_exists' => 'Spiacente, non puoi creare un nuovo record con lo stesso nome. Usa quello esistente.',
    'socail_user_not_found' => 'Account utente social non trovato. Registrati per favore',

    'areYouSure'=>'Sei sicuro di voler eliminare questo record?',
    'areYouSureapprove'=>'Sei sicuro di voler approvare questo record?',
    'areYouSurerestore'=>'Sei sicuro di voler ripristinare questo database? Cancellerà quello attuale.',
    'deletetitle'=>'Conferma eliminazione',
    'restoretitle'=>'Conferma ripristino',
    'approvaltitle'=>'Conferma approvazione',
    'areYouSureRestore'=>'Sei sicuro di voler ripristinare questo record?',
    'error_message'   => 'Qualcosa è andato storto... riprova più tardi!',
    'has_service_error' => 'Impossibile eliminare questa categoria di servizi perché ha servizi associati.',
    'no_record_found' => 'Nessun record trovato!',
    'suspened'=> "Il tuo account è stato sospeso!",
    'invalid_email'=>'Email non valida',
    'invalid_otp'=>'OTP non valido',
    'invalid_pin'=>'PIN non valido',
    'wrong_credentials'=>'Queste credenziali non corrispondono ai nostri record!',
    'not_activate'=>'Il tuo account non è attivato.',
    'otp_sent_email'=>'OTP inviato con successo alla tua email registrata',
    'expire_otp'=> 'OTP scaduto',
    'verified_otp'=> 'OTP verificato con successo.',
    'invalid_token_email'=> 'Token o email non valido!',
    'success'=>'Successo',
    'register_success' => 'Il tuo account è stato creato con successo! Attendi l’approvazione!',
    'login_success'=>'Accesso effettuato con successo!',
    'logout_confirmation' => 'Sei sicuro di voler uscire?',
    'logout_success'=>'Disconnessione avvenuta con successo!',
    'logout_fail'=>'Disconnessione fallita, riprova!',
    'warning_select_record'=> 'Seleziona almeno un record',
    'required_role'=> "L’utente con l’email specificata non ha il ruolo richiesto.",

    'invalid_token'                 => 'Il tuo token di accesso è scaduto. Effettua nuovamente il login.',
    'not_authorized'                => 'Non autorizzato ad accedere a questa risorsa',
    'not_found'                     => 'Non trovato!',
    'endpoint_not_found'            => 'Endpoint non trovato',
    'resource_not_found'            => 'Risorsa non trovata',
    'token_invalid'                 => 'Token non valido',
    'unexpected'                    => 'Eccezione imprevista. Riprova più tardi',

    'data_retrieved_successfully'   => 'Dati recuperati con successo',
    'record_retrieved_successfully' => 'Record recuperato con successo',
    'record_created_successfully'   => 'Record creato con successo',
    'record_updated_successfully'   => 'Record aggiornato con successo',
    'record_deleted_successfully'   => 'Record eliminato con successo',
    'password_updated_successfully' => 'Password aggiornata con successo',
    'old_password_incorrect'        => 'Vecchia password errata',
    'profile_updated_successfully'  => 'Profilo aggiornato con successo',
    'account_deactivate'            => 'Il tuo account è stato disattivato. Contatta l’amministratore.',
    'user_account_deactivate'       => 'Il tuo account è stato disattivato.',

    'contact' => [
        'store' => [
            'success' => "Il tuo messaggio è stato inviato con successo. Ti risponderemo al più presto."
        ]
    ],
    'rating' => [
        'store' => [
            'success' => "Il tuo feedback è stato inviato con successo. Grazie per averci aiutato a migliorare il nostro servizio."
        ]
    ],

    'notification'=>[
        'not_found' => 'Notifica non trovata',
        'mark_as_read' => 'Notifica contrassegnata come letta',
        'no_notification'=>'Nessuna notifica da cancellare!',
        'clear_notification' => 'Tutte le notifiche sono state cancellate',
        'delete'             => 'Notifica eliminata con successo!',
    ],

    'warning_messages' => [
        'milestone_not_selected' => "Seleziona una milestone"
    ],

    'register_messages' => [
        'send_otp' => "OTP inviato per verificare il numero di telefono. Scadrà dopo 5 minuti",
        'otp_expired' => "OTP scaduto",
        'otp_invalid' => "OTP non valido",
        'success' => "Utente registrato con successo",
        'otp_verified' => "OTP verificato con successo",
    ],

    'gender'=> [
         'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    ],

    'price_type' => [
        'hourly' => 'Orario',
        'daily' => 'Giornaliero',
    ],  

    'crud'=>[
        'cannot_delete_attached' => 'Impossibile eliminare questo record perché è associato ad altri record.',
    ],

    'professional_have_portfolio' => 'Solo i professionisti hanno portfolio.',
    'portfolio_updated' => 'Portfolio aggiornato con successo.',
    'portfolio_match_des' => 'Il numero di file del portfolio deve corrispondere al numero di descrizioni.',
    'language_update' => 'Lingua aggiornata con successo.',
    'unautherized_role' => 'Ruolo non autorizzato',

    'availability_saved_successfully' => 'Disponibilità salvata con successo.',
    'only_professionals_can_see_availability' => 'Solo i professionisti possono vedere la loro disponibilità nel profilo.',
    'availability_not_found' => 'Disponibilità non trovata.',

    'invalid_booking_id' => 'ID prenotazione non valido.',
    'booking_not_found' => 'Prenotazione non trovata.',
    'no_role_assigned' => 'L’utente non ha alcun ruolo assegnato.',
    'booking_already_canceled' => 'La prenotazione è già stata annullata. Modifica dello stato non consentita.',
    'invalid_status' => 'Stato fornito non valido.',
    'customer_cancel_only' => 'Solo i clienti possono annullare le prenotazioni.',
    'booking_status_updated' => "Stato prenotazione aggiornato a ':status' con successo.",
    'unexpected_error' => 'Si è verificato un errore imprevisto.',
    'only_professional_access' => 'Solo i professionisti possono accedere a questa risorsa.',
    'professional_not_found' => 'Professionista non trovato.',
    "not_allow_login_wrong"=> "Il tipo di account selezionato non corrisponde alle tue credenziali. Controlla e riprova.",
    'subscription_payment_added' => 'Abbonamento e pagamento aggiunti con successo',

    'notifications' => [
        'notification_all_read' => 'Tutte le notifiche sono state contrassegnate come lette.',
        'notification_read' => 'Notifica contrassegnata come letta.',
        'notification_already_read' => 'Notifica già letta.',
        'all_notifications_already_read' => 'Tutte le notifiche sono già lette.',

        'message_notification_title' => 'Messaggio',
        'message_notification_body' => 'Hai un nuovo messaggio da :sender',

        'review_notification_title' => 'Nuova recensione ricevuta',
        'review_notification_body' => 'Hai ricevuto una nuova recensione da :sender',

        'favorite_notification_title' => 'Aggiunto ai preferiti',
        'favorite_notification_body' => 'Il cliente :customer ti ha aggiunto alla sua lista dei preferiti.',

        'profile_view_notification_title' => 'Profilo visualizzato',
        'profile_view_notification_body' => 'Qualcuno ha visualizzato il tuo profilo.',

        'request_notification_title' => 'Nuova richiesta ricevuta',
        'request_notification_body' => 'Hai una nuova richiesta da :sender.',

        'specialty_notification_title' => 'Nuova specialità aggiunta',
        'specialty_notification_body' => 'Una nuova specialità :name è stata aggiunta al sistema.',

        'specialty_request_accepted_title' => 'Richiesta specialità accettata',
        'specialty_request_accepted_body' => 'La specialità ":name" è stata accettata e aggiunta al sistema.',

        'specialty_added_by_master_notification_title' => 'Specialità aggiunta dal Master',
        'specialty_added_by_master_notification_body' => 'Un master ha aggiunto la specialità ":name" che hai richiesto.',

        'professional_notification_title' => 'Nuovo abbonamento professionale',
        'professional_notification_body'  => 'Il professionista :customer si è appena abbonato a un nuovo piano.',

        'review_reminder_title' => 'Condividi la tua opinione!',
        'review_reminder_1_hour' => 'Prenditi un momento per recensire la tua recente prenotazione completata circa un’ora fa.',
        'review_reminder_24_hours' => 'Prenditi un momento per recensire la tua prenotazione completata circa un giorno fa.',
        'review_reminder_3_days' => 'Prenditi un momento per recensire la tua prenotazione completata tre giorni fa.',
        'review_reminder_7_days' => 'Prenditi un momento per recensire la tua prenotazione completata una settimana fa.',

        'ticket_notification_title' => 'Hai una nuova risposta sul tuo ticket',
        'ticket_notification_body' => 'Hai una nuova risposta dal supporto sul ticket :ticket_number.',

        'all_notifications_marked_read' => 'Tutte le notifiche sono state contrassegnate come lette.',
        
        // MISSING TRANSLATIONS IN ITALIAN
        'professional_new_booking_request_notification_title' => 'Nuova richiesta di prenotazione ricevuta!',
        'professional_new_booking_request_notification_body' =>
        'Hai ricevuto una nuova richiesta di servizio da :customer_name per :service il :date alle :time. Controlla i dettagli e conferma o rifiuta la prenotazione tempestivamente.',

        // notify customer for booking canceled by professional
        'customer_booking_canceled_by_pro_title' => 'Servizio annullato',
        'customer_booking_canceled_by_pro_body' =>
        'Il tuo servizio con :professional_name è stato annullato. Puoi prenotare nuovamente in qualsiasi momento dalla tua dashboard.',

        // notify professional for booking canceled by customer
        'professional_booking_canceled_by_customer_title' => 'Servizio annullato',
        'professional_booking_canceled_by_customer_body' =>
        'Il servizio con :customer_name è stato annullato.',

        // notify customer for booking confirmation by professional
        'customer_booking_confirmed_by_pro_title' => 'Prenotazione confermata!',
        'customer_booking_confirmed_by_pro_body' =>
        'La tua prenotazione con :professional_name è confermata per il :date alle :time. Rilassati — pensiamo a tutto noi!',

    ],

    'receiver_not_found' => 'Utente destinatario non trovato.',
    'message_send' => 'Messaggio inviato con successo',
    'message_delete' => 'Messaggio eliminato con successo',
    'message_already_deleted' => 'Messaggio già eliminato da te.',
    'block_conversation' => 'Conversazione bloccata',
    'unblock_conversation' => 'Conversazione sbloccata',
    'delete_conversation' => 'Conversazione eliminata con successo',
    'conversation_not_found'  => 'Conversazione non trovata.',
    'report_created'    => 'Segnalazione creata.',
    'customer_can_report' => 'Solo i clienti possono segnalare i professionisti.',
    'customer_can_block' => 'Solo i clienti possono bloccare i professionisti.',
    'customer_can_view_professional' => 'Solo i clienti possono visualizzare i dettagli dei professionisti.',
    'you_can_only_review_professionals' => 'Puoi recensire solo utenti con un ruolo professionale.',
    'you_have_already_reviewed_this_professional' => 'Hai già recensito questo professionista.',
    'invalid_registration_step' => 'Fase di registrazione non valida.',
    'no_valid_participant' => 'Nessun partecipante valido trovato in questa conversazione.',
    'professional_availability_see' => 'Solo i professionisti possono vedere la propria disponibilità nel profilo.',
    'review_not_found' => 'Recensione non trovata.',
    'not_authorized_update_review' => 'Non sei autorizzato ad aggiornare questa recensione.',
    'not_authorized_delete_review' => 'Non sei autorizzato a eliminare questa recensione.',
    'professional_can_report' => 'Solo i professionisti possono segnalare recensioni.',
    'professional_can_buy_plan' => 'Solo i professionisti possono acquistare piani di abbonamento.',
    'no_subscription_history' => 'Nessuna cronologia di abbonamento trovata.',
    'login_to_upgrade_subscription' => 'Devi effettuare l’accesso per aggiornare un abbonamento.',
    'login_to_renew_subscription' => 'Devi effettuare l’accesso per rinnovare un abbonamento.',
    'not_subscribed' => 'Nessun abbonamento trovato.',
    'subscription_auto_renew'=> 'L’abbonamento è già impostato per il rinnovo automatico.',
    'subscription_already_cancelled' => 'Abbonamento già annullato.',
    'subscription_cancelled' => 'Abbonamento annullato con successo.',
    'review_report_success' => 'Recensione segnalata con successo.',
    'review_delete_success' => 'Recensione eliminata con successo.',
    'review_update_success' => 'Recensione aggiornata con successo.',
    'payment_method_updated' => 'Metodo di pagamento predefinito aggiornato',
    'payment_not_found' => 'Metodo di pagamento non trovato',
    'payment_removed_success' => 'Metodo di pagamento rimosso con successo',
    'account_delete' => 'Account eliminato con successo',
    'account_not_found' => 'Account non trovato',
    'messageSubmitted' => 'Messaggio inviato con successo.',
    'ticket_closed' => 'Questo ticket è chiuso e non può essere riaperto.',
    'ticket_not_found' => 'Ticket non trovato.',
    'basic_plan_name' => 'Piano Base',
    'basic_plan_des'  => '<p>Inserimento nella directory dei servizi<br>Risposte clienti limitate</p>',

    'scrapped_professional_removed' => 'Hai rifiutato l’invito con successo.',
    'scrapped_professional_not_found' => 'Questo invito non è più disponibile o è già stato gestito.',
    'redirect_invitation_message' => 'Verrai reindirizzato a breve. Per favore non aggiornare questa pagina.',

];
