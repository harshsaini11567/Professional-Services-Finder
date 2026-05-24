<?php

return [

    'crud'=>[
        'add_record'    => 'Erfolgreich hinzugefügt!',
        'update_record' => 'Erfolgreich aktualisiert!',
        'delete_record' => 'Dieser Eintrag wurde erfolgreich gelöscht!',
        'restore_record'=> 'Dieser Eintrag wurde erfolgreich wiederhergestellt!',
        'merge_record'  => 'Dieser Eintrag wurde erfolgreich zusammengeführt!',
        'approve_record'=> 'Eintrag erfolgreich genehmigt!',
        'status_update' => 'Status erfolgreich aktualisiert!',

        'subscription_plan_taken' => 'Abonnementplan kann nicht gelöscht werden, da er bereits von Benutzern genutzt wird.',

        'profile' => [
            'remove_image' => 'Profilbild erfolgreich entfernt',
            'remove_image_not_found' => 'Profilbild nicht gefunden',
            'onceClickedRecordDeleted' => 'Möchten Sie das Profilbild wirklich entfernen?'
        ]
    ],

    'account_deactivate' => 'Ihr Konto wurde deaktiviert.',
    'access_denied'      => 'Zugriff verweigert. Sie dürfen sich hier nicht anmelden.',
    'account_ban'        => 'Ihr Konto wurde gesperrt. Bitte kontaktieren Sie den Administrator.',
    'account_approval'   => 'Ihr Konto ist nicht genehmigt. Bitte warten Sie auf die Genehmigung durch den Administrator.',

    'unable_to_add_blank_field' => 'Entschuldigung, leeres Feld kann nicht hinzugefügt werden in',
    'data_already_exists' => 'Entschuldigung, Sie können keinen neuen Eintrag mit demselben Namen erstellen. Bitte verwenden Sie den vorhandenen.',
    'socail_user_not_found' => 'Soziales Benutzerkonto nicht gefunden. Bitte registrieren.',

    'areYouSure'=>'Sind Sie sicher, dass Sie diesen Eintrag löschen möchten?',
    'areYouSureapprove'=>'Sind Sie sicher, dass Sie diesen Eintrag genehmigen möchten?',
    'areYouSurerestore'=>'Sind Sie sicher, dass Sie diese Datenbank wiederherstellen möchten? Ihre aktuelle Datenbank wird gelöscht.',
    'deletetitle'=>'Löschbestätigung',
    'restoretitle'=>'Wiederherstellungsbestätigung',
    'approvaltitle'=>'Genehmigungsbestätigung',
    'areYouSureRestore'=>'Sind Sie sicher, dass Sie diesen Eintrag wiederherstellen möchten?',
    'error_message'   => 'Etwas ist schiefgelaufen... bitte versuchen Sie es später erneut!',
    'has_service_error' => 'Diese Dienstkategorie kann nicht gelöscht werden, da sie mit einem Dienst verknüpft ist.',
    'no_record_found' => 'Keine Einträge gefunden!',
    'suspened'=> "Ihr Konto wurde gesperrt!",
    'invalid_email'=>'Ungültige E-Mail',
    'invalid_otp'=>'Ungültiges OTP',
    'invalid_pin'=>'Ungültige PIN',
    'wrong_credentials'=>'Diese Zugangsdaten stimmen nicht mit unseren Aufzeichnungen überein!',
    'not_activate'=>'Ihr Konto ist nicht aktiviert.',
    'otp_sent_email'=>'OTP wurde erfolgreich an Ihre registrierte E-Mail gesendet',
    'expire_otp'=> 'OTP ist abgelaufen',
    'verified_otp'=> 'OTP erfolgreich verifiziert.',
    'invalid_token_email'=> 'Ungültiges Token oder E-Mail!',
    'success'=>'Erfolg',
    'register_success' => 'Ihr Konto wurde erfolgreich erstellt! Bitte warten Sie auf die Genehmigung!',
    'login_success'=>'Erfolgreich eingeloggt!',
    'logout_confirmation' => 'Sind Sie sicher, dass Sie sich abmelden möchten?',
    'logout_success'=>'Erfolgreich abgemeldet!',
    'logout_fail'=>'Abmeldung fehlgeschlagen, bitte versuchen Sie es erneut!',
    'warning_select_record'=> 'Bitte wählen Sie mindestens einen Eintrag',
    'required_role'=> "Benutzer mit der angegebenen E-Mail hat nicht die erforderliche Rolle.",

    'invalid_token'                 => 'Ihr Zugriffstoken ist abgelaufen. Bitte melden Sie sich erneut an.',
    'not_authorized'                => 'Nicht berechtigt, auf diese Ressource zuzugreifen',
    'not_found'                     => 'Nicht gefunden!',
    'endpoint_not_found'            => 'Endpunkt nicht gefunden',
    'resource_not_found'            => 'Ressource nicht gefunden',
    'token_invalid'                 => 'Token ist ungültig',
    'unexpected'                    => 'Unerwartete Ausnahme. Versuchen Sie es später erneut',

    'data_retrieved_successfully'   => 'Daten erfolgreich abgerufen',
    'record_retrieved_successfully' => 'Eintrag erfolgreich abgerufen',
    'record_created_successfully'   => 'Eintrag erfolgreich erstellt',
    'record_updated_successfully'   => 'Eintrag erfolgreich aktualisiert',
    'record_deleted_successfully'   => 'Eintrag erfolgreich gelöscht',
    'password_updated_successfully' => 'Passwort erfolgreich aktualisiert',
    'old_password_incorrect'        => 'Altes Passwort ist falsch',
    'profile_updated_successfully'  => 'Profil erfolgreich aktualisiert',
    'user_account_deactivate'       => 'Ihr Konto wurde deaktiviert. Bitte wenden Sie sich an den Administrator.',

    'contact' => [
        'store' => [
            'success' => "Ihre Nachricht wurde erfolgreich gesendet. Wir werden uns so schnell wie möglich bei Ihnen melden."
        ]
    ],
    'rating' => [
        'store' => [
            'success' => "Ihr Feedback wurde erfolgreich übermittelt. Vielen Dank für Ihre Zeit und Mühe, unseren Service zu verbessern."
        ]
    ],

    'notification'=>[
        'not_found' => 'Benachrichtigung nicht gefunden',
        'mark_as_read' => 'Benachrichtigung als gelesen markiert',
        'no_notification'=>'Keine Benachrichtigungen zum Löschen!',
        'clear_notification' => 'Alle Benachrichtigungen wurden gelöscht',
        'delete'             => 'Benachrichtigung erfolgreich gelöscht!',
    ],

    'warning_messages' => [
        'milestone_not_selected' => "Bitte wählen Sie einen Meilenstein"
    ],

    'register_messages' => [
        'send_otp' => "OTP wurde zum Verifizieren der Telefonnummer gesendet. OTP läuft nach 5 Minuten ab",
        'otp_expired' => "OTP ist abgelaufen",
        'otp_invalid' => "Ungültiges OTP",
        'success' => "Benutzer erfolgreich registriert",
        'otp_verified' => "OTP erfolgreich verifiziert",
    ],

    'gender'=> [
        'male' => 'Männlich',
        'female' => 'Weiblich',
        'other' => 'Andere'
    ],

    'price_type' => [
        'hourly' => 'Stündlich',
        'daily' => 'Täglich',
    ],  

    'professional_have_portfolio' => 'Nur Fachleute haben Portfolios.',
    'portfolio_updated' => 'Portfolio erfolgreich aktualisiert.',
    'portfolio_match_des' => 'Die Anzahl der Portfolio-Dateien muss mit der Anzahl der Beschreibungen übereinstimmen.',
    'language_update' => 'Sprache erfolgreich aktualisiert.',
    'unautherized_role' => 'Rolle nicht autorisiert',

    'availability_saved_successfully' => 'Verfügbarkeit erfolgreich gespeichert.',
    'only_professionals_can_see_availability' => 'Nur Fachleute können ihre Verfügbarkeit im Profil sehen.',
    'availability_not_found' => 'Verfügbarkeit nicht gefunden.',

    'invalid_booking_id' => 'Ungültige Buchungs-ID.',
    'booking_not_found' => 'Buchung nicht gefunden.',
    'no_role_assigned' => 'Benutzer hat keine Rolle zugewiesen.',
    'booking_already_canceled' => 'Buchung wurde bereits storniert. Statusänderung nicht erlaubt.',
    'invalid_status' => 'Ungültiger Status angegeben.',
    'customer_cancel_only' => 'Nur Kunden dürfen Buchungen stornieren.',
    'booking_status_updated' => "Buchungsstatus erfolgreich auf ':status' aktualisiert.",
    'unexpected_error' => 'Ein unerwarteter Fehler ist aufgetreten.',
    'only_professional_access' => 'Nur Fachleute dürfen auf diese Ressource zugreifen.',
    'professional_not_found' => 'Fachmann nicht gefunden.',
    "not_allow_login_wrong"=> "Der ausgewählte Kontotyp stimmt nicht mit Ihren Anmeldedaten überein. Bitte überprüfen und erneut versuchen.",
    'subscription_payment_added' => 'Abonnement & Zahlung erfolgreich hinzugefügt',

    'notifications' => [
        'notification_all_read' => 'Alle Benachrichtigungen als gelesen markiert.',
        'notification_read' => 'Benachrichtigung als gelesen markiert.',
        'notification_already_read' => 'Benachrichtigung ist bereits gelesen.',
        'all_notifications_already_read' => 'Alle Benachrichtigungen sind bereits gelesen.',

        'message_notification_title' => 'Nachricht',
        'message_notification_body' => 'Sie haben eine neue Nachricht von :sender',

        'review_notification_title' => 'Neue Bewertung erhalten',
        'review_notification_body' => 'Sie haben eine neue Bewertung von :sender erhalten',

        'favorite_notification_title' => 'Zu Favoriten hinzugefügt',
        'favorite_notification_body' => 'Kunde :customer hat Sie zu seiner Favoritenliste hinzugefügt.',

        'profile_view_notification_title' => 'Profil angesehen',
        'profile_view_notification_body' => 'Jemand hat Ihr Profil angesehen.',

        'request_notification_title' => 'Neue Anfrage erhalten',
        'request_notification_body' => 'Sie haben eine neue Anfrage von :sender.',

        'specialty_notification_title' => 'Neue Spezialisierung hinzugefügt',
        'specialty_notification_body' => 'Eine neue Spezialisierung :name wurde zum System hinzugefügt.',

        'specialty_request_accepted_title' => 'Spezialisierungsanfrage akzeptiert',
        'specialty_request_accepted_body' => 'Die Spezialisierung ":name" wurde akzeptiert und zum System hinzugefügt.',

        'specialty_added_by_master_notification_title' => 'Spezialisierung vom Master hinzugefügt',
        'specialty_added_by_master_notification_body' => 'Ein Master hat die von Ihnen angeforderte Spezialisierung ":name" hinzugefügt.',

        'professional_notification_title' => 'Neue Fachabonnement',
        'professional_notification_body'  => 'Fachmann :customer hat gerade ein neues Paket abonniert.',

        'review_reminder_title' => 'Teilen Sie Ihr Feedback!',
        'review_reminder_1_hour' => 'Bitte nehmen Sie sich einen Moment Zeit, um Ihre kürzliche Buchung zu bewerten, die vor etwa einer Stunde abgeschlossen wurde.',
        'review_reminder_24_hours' => 'Bitte nehmen Sie sich einen Moment Zeit, um Ihre Buchung zu bewerten, die vor etwa einem Tag abgeschlossen wurde.',
        'review_reminder_3_days' => 'Bitte nehmen Sie sich einen Moment Zeit, um Ihre Buchung zu bewerten, die vor drei Tagen abgeschlossen wurde.',
        'review_reminder_7_days' => 'Bitte nehmen Sie sich einen Moment Zeit, um Ihre Buchung zu bewerten, die vor einer Woche abgeschlossen wurde.',
        
        'ticket_notification_title' => 'Sie haben eine neue Antwort auf Ihr Ticket',
        'ticket_notification_body' => 'Sie haben eine neue Antwort vom Support zu Ticket :ticket_number.',

        // MISSING TRANSLATIONS IN GERMAN
        'all_notifications_marked_read' => 'Alle Benachrichtigungen wurden als gelesen markiert.',

        'professional_new_booking_request_notification_title' => 'Neue Buchungsanfrage erhalten!',
        'professional_new_booking_request_notification_body' =>
        'Sie haben eine neue Serviceanfrage von :customer_name für :service am :date um :time erhalten. Bitte prüfen Sie die Details und bestätigen oder lehnen Sie die Buchung zeitnah ab.',

        // notify customer for booking canceled by professional
        'customer_booking_canceled_by_pro_title' => 'Service storniert',
        'customer_booking_canceled_by_pro_body' =>
        'Ihr Service mit :professional_name wurde storniert. Sie können jederzeit über Ihr Dashboard erneut buchen.',

        // notify professional for booking canceled by customer
        'professional_booking_canceled_by_customer_title' => 'Service storniert',
        'professional_booking_canceled_by_customer_body' =>
        'Der Service mit :customer_name wurde storniert.',

        // notify customer for booking confirmation by professional
        'customer_booking_confirmed_by_pro_title' => 'Buchung bestätigt!',
        'customer_booking_confirmed_by_pro_body' =>
        'Ihre Buchung mit :professional_name ist für :date um :time bestätigt. Lehnen Sie sich zurück – wir kümmern uns um den Rest!',

    ],

    'crud'=>[
        'cannot_delete_attached' => 'Dieser Datensatz kann nicht gelöscht werden, da er mit anderen Datensätzen verknüpft ist.',
    ],

    'receiver_not_found' => 'Empfänger nicht gefunden.',
    'message_send' => 'Nachricht erfolgreich gesendet',
    'message_delete' => 'Nachricht erfolgreich gelöscht',
    'message_already_deleted' => 'Nachricht wurde bereits von Ihnen gelöscht.',
    'block_conversation' => 'Konversation blockiert',
    'unblock_conversation' => 'Konversation entsperrt',
    'delete_conversation' => 'Konversation erfolgreich gelöscht',
    'conversation_not_found'  => 'Konversation nicht gefunden.',
    'report_created'    => 'Bericht erstellt.',
    'customer_can_report' => 'Nur Kunden können Fachleute melden.',
    'customer_can_block' => 'Nur Kunden können Fachleute blockieren.',
    'customer_can_view_professional' => 'Nur Kunden können die Profildetails von Fachleuten sehen.',
    'you_can_only_review_professionals' => 'Sie können nur Benutzer mit einer professionellen Rolle bewerten.',
    'you_have_already_reviewed_this_professional' => 'Sie haben diesen Fachmann bereits bewertet.',
    'invalid_registration_step' => 'Ungültiger Registrierungsschritt.',
    'no_valid_participant' => 'Kein gültiger Teilnehmer in diesem Gespräch gefunden.',
    'professional_availability_see' => 'Nur Fachleute können ihre Verfügbarkeit im Profil sehen.',
    'review_not_found' => 'Bewertung nicht gefunden.',
    'not_authorized_update_review' => 'Sie sind nicht berechtigt, diese Bewertung zu aktualisieren.',
    'not_authorized_delete_review' => 'Sie sind nicht berechtigt, diese Bewertung zu löschen.',
    'professional_can_report' => 'Nur Fachleute können Bewertungen melden.',
    'professional_can_buy_plan' => 'Nur Fachleute können Abonnementpläne kaufen.',
    'no_subscription_history' => 'Kein Abonnementverlauf gefunden.',
    'login_to_upgrade_subscription' => 'Sie müssen eingeloggt sein, um ein Abonnement zu aktualisieren.',
    'login_to_renew_subscription' => 'Sie müssen eingeloggt sein, um ein Abonnement zu verlängern.',
    'not_subscribed' => 'Kein Abonnement gefunden.',
    'subscription_auto_renew'=> 'Das Abonnement ist bereits auf automatische Verlängerung eingestellt.',
    'subscription_already_cancelled' => 'Abonnement bereits gekündigt.',
    'subscription_cancelled' => 'Abonnement erfolgreich gekündigt.',
    'review_report_success' => 'Bewertung erfolgreich gemeldet.',
    'review_delete_success' => 'Bewertung erfolgreich gelöscht.',
    'review_update_success' => 'Bewertung erfolgreich aktualisiert.',
    'payment_method_updated' => 'Standard-Zahlungsmethode aktualisiert',
    'payment_not_found' => 'Zahlungsmethode nicht gefunden',
    'payment_removed_success' => 'Zahlungsmethode erfolgreich entfernt',
    'account_delete' => 'Konto erfolgreich gelöscht',
    'account_not_found' => 'Konto nicht gefunden',
    'messageSubmitted' => 'Message soumis avec succès.',
    'ticket_closed' => 'Dieses Ticket ist geschlossen und kann nicht wieder geöffnet werden.',
    'ticket_not_found' => 'Ticket nicht gefunden.',
    'basic_plan_name' => 'Basisplan',
    'basic_plan_des'  => '<p>Eintrag im Serviceverzeichnis<br>Begrenzte Kundenantworten</p>',

    'scrapped_professional_removed' => 'Sie haben die Einladung erfolgreich abgelehnt.',
    'scrapped_professional_not_found' => 'Diese Einladung ist nicht mehr verfügbar oder wurde bereits bearbeitet.',
    'redirect_invitation_message' => 'Sie werden in Kürze weitergeleitet. Bitte aktualisieren Sie diese Seite nicht.',

];
