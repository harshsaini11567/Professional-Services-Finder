<?php

return [ 
    'user_register_welcome_mail_professional' => [
        'subject' => 'Willkommen auf der Juste-Plattform',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => "Willkommen auf der Juste-Plattform! Wir freuen uns sehr, dass Sie sich uns anschließen. Ihre Anfrage wurde erhalten und wird in Kürze von unserem Team überprüft. Sie werden benachrichtigt, sobald sie genehmigt wurde.",
            'line3' => 'Vielen Dank, dass Sie sich uns angeschlossen haben!',
        ]
    ],

    'user_register_welcome_mail_customer' => [
        'subject' => 'Willkommen auf der Juste-Plattform',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => "Willkommen auf der Juste-Plattform! Wir freuen uns sehr, Sie bei uns zu haben. Sie können sich nun einloggen und qualifizierte Fachkräfte in Ihrer Nähe entdecken, um die gewünschten Dienstleistungen zu erhalten.",
            'line3' => 'Vielen Dank, dass Sie sich uns angeschlossen haben!',
        ]
    ],

    'user_register_mail_super_admin' => [
        'subject' => 'Ein neuer Benutzer hat sich registriert',
        'body' => [
            'line1' => 'Hallo,',
            'line2' => "Ein neuer Benutzer hat sich soeben auf der Plattform registriert:",
            'line3' => '<strong>Name:</strong> :username',
            'line4' => '<strong>E-Mail:</strong> :userEmail',
            'line5' => '<strong>Rolle:</strong> :role',
            'line6' => '<strong>Mobilnummer:</strong> :phone_number',
            'line7' => 'Bitte überprüfen Sie bei Bedarf sein Profil.',
        ]
    ],

    'user_account_deleted_customer' => [
        'subject' => 'Ihr Juste-Konto wurde gelöscht',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => 'Wir möchten Sie informieren, dass Ihr Konto auf der Juste-Plattform auf Ihre Anfrage oder aufgrund unserer Richtlinien gelöscht wurde.',
            'line3' => 'Wenn dies ein Fehler war oder Sie zurückkehren möchten, können Sie jederzeit ein neues Konto erstellen.',
        ],
    ],

    'user_account_deleted_professional' => [
        'subject' => 'Ihr Juste-Konto wurde gelöscht',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => 'Wir möchten Sie informieren, dass Ihr Konto auf der Juste-Plattform auf Ihre Anfrage oder aufgrund unserer Richtlinien gelöscht wurde.',
            'line3' => 'Wenn dies ein Fehler war oder Sie zurückkehren möchten, können Sie jederzeit ein neues Konto erstellen.',
        ],
    ],

    'user_account_ban_professional' => [
        'subject' => 'Ihr professionelles Konto wurde gesperrt',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => "Wir bedauern, Ihnen mitteilen zu müssen, dass Ihr professionelles Konto auf der Juste-Plattform aufgrund eines Verstoßes gegen unsere Richtlinien oder ungewöhnlicher Aktivitäten vorübergehend gesperrt wurde.",
            'line3' => "Wenn Sie glauben, dass dies ein Fehler ist, kontaktieren Sie bitte unser Support-Team, um das Problem zu klären.",
            'line4' => "Vielen Dank für Ihr Verständnis.",
        ]
    ],

    'user_account_unban_professional' => [
        'subject' => 'Ihr professionelles Konto wurde wiederhergestellt',
        'body' => [
            'line1' => 'Liebe/r :user_name,',
            'line2' => "Gute Nachrichten! Ihr professionelles Konto auf der Juste-Plattform wurde wiederhergestellt und ist nun wieder aktiv.",
            'line3' => "Sie können sich nun einloggen und Ihre Dienstleistungen wieder anbieten.",
            'line4' => "Vielen Dank, dass Sie ein geschätztes Mitglied unserer Community sind.",
        ],
    ],

    'user_account_approved_professional' => [
        'subject' => 'Ihr professionelles Konto wurde genehmigt',
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Gute Nachrichten! Ihr professionelles Konto wurde genehmigt.',
            'line3' => 'Sie können sich jetzt einloggen und Ihre Dienstleistungen auf der Plattform anbieten.',
        ],
    ],

    'user_account_reject_professional' => [
        'subject' => 'Ihr Antrag auf ein professionelles Konto wurde abgelehnt',
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Wir bedauern, Ihnen mitteilen zu müssen, dass Ihr Antrag auf ein professionelles Konto nach Überprüfung abgelehnt wurde.',
            'line3' => 'Sie können unser Support-Team für weitere Informationen kontaktieren oder sich erneut bewerben, sobald die Probleme behoben sind.',
        ],
    ],

    'user_account_decline_professional' => [
        'subject' => 'Ihre professionelle Registrierung wurde abgelehnt',
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Ihr Antrag auf professionelle Registrierung wurde abgelehnt.',
            'line3' => 'Bitte kontaktieren Sie unser Support-Team, wenn Sie glauben, dass dies ein Fehler war.',
        ],
    ],

    'ticket_support_form' => [
        'subject' => 'Neue Kontaktformular-Anfrage',
        'body' => [
            'line1' => 'Hallo,',
            'line2' => "Sie haben eine neue Nachricht über das Kontaktformular auf Ihrer Plattform erhalten.",
            'line3' => '<strong>Benutzerinformationen:</strong>',
            'line4' => '<strong>Name:</strong> :name',
            'line5' => '<strong>E-Mail:</strong> :email',
            'line6' => '<strong>Nachricht:</strong>',
            'line7' => ' :messageContent',
            'line8' => 'Bitte antworten Sie dem Benutzer so schnell wie möglich.'
        ]
    ],
    
    'subscription_activation_mail_master' => [
        'subject' => 'Ihr Abonnement ist aktiviert',
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => "Danke, dass Sie unseren <strong>:plan_name</strong>-Plan abonniert haben.",
            'line3' => '<strong>Abrechnungszeitraum</strong>: :billing_cycle',
            'line4' => '<strong>Startdatum</strong>: :start_date',
            'line5' => '<strong>Enddatum</strong>: :end_date',
            'line6' => '<strong>Bezahlter Betrag</strong>: :price CHF',
            'line7' => 'Ihr Abonnement ist nun aktiv. Genießen Sie alle Funktionen Ihres Plans!',
        ]
    ],

    'subscription_activation_mail_super_admin' => [
        'subject' => 'Neues Abonnement gekauft',
        'body' => [
            'line1' => 'Hallo,',
            'line2' => "Ein neues Abonnement wurde gekauft von:",
            'line3' => '<strong>Name:</strong> :user_name',
            'line4' => '<strong>E-Mail:</strong> :user_email',
            'line5' => '<strong>Mobil:</strong> :phone_number',
            'line6' => '<strong>Planname:</strong> :plan_name',
            'line7' => '<strong>Abrechnungszeitraum:</strong> :billing_cycle',
            'line8' => '<strong>Bezahlter Betrag:</strong> :price CHF',
            'line9' => '<strong>Startdatum:</strong> :start_date',
            'line10' => '<strong>Enddatum:</strong> :end_date',
        ]
    ],

    'subscription_plan_deactivated_master' => [
        'subject' => 'Ihr Abonnementplan wurde deaktiviert',
        'body' => [
            'line1' => 'Hallo :user_name',
            'line2' => "Wir möchten Sie informieren, dass Ihr aktueller Abonnementplan <strong>:plan_name</strong> vom Administrator deaktiviert wurde.",
            'line3' => 'Sie können den Plan weiterhin bis <strong>:end_date</strong> nutzen, aber er wird nicht automatisch erneuert. Bitte wählen Sie einen neuen Plan, um Unterbrechungen zu vermeiden.',
        ]
    ],

    'subscription_plan_activated_master' => [
        'subject' => 'Gute Nachrichten! Ihr Abonnementplan ist wieder aktiv',
        'body' => [
            'line1' => 'Hallo :user_name',
            'line2' => 'Wir freuen uns, Ihnen mitteilen zu können, dass Ihr Abonnementplan <strong>:plan_name</strong> vom Administrator reaktiviert wurde.',
            'line3' => 'Wenn Ihr Abonnement zuvor abgelaufen ist, können Sie diesen Plan erneut über Ihr Dashboard erwerben.',
        ]
    ],

    'subscription_expire_reminder' => [
        'subject' => 'Ihr Abonnement läuft in :days_left Tagen ab',
        'body' => [
            'line1' => 'Hallo :user_name',
            'line2' => 'Ihr Abonnement läuft in <strong>:days_left Tagen</strong> ab.',
            'line3' => 'Details zum Plan',
            'line3_a' => 'Plan:',
            'line3_b' => 'Preis:',
            'line3_c' => 'Ablaufdatum:',
            'line4' => 'Bitte verlängern Sie Ihr Abonnement, um eine Serviceunterbrechung zu vermeiden.',
        ]
    ],

    'master_subscription_expired_renew_mail' => [
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Ihr :plan_name Abonnement ist abgelaufen.',
            'line3' => 'Ablaufdatum: :expiry_date',
            'line4' => 'Verlängerungsbetrag: :renewal_price €',
            'line5' => 'Um unsere Dienste weiterhin nutzen zu können, verlängern Sie bitte Ihr Abonnement.',
            'line6' => 'Verlängern Sie jetzt, um Unterbrechungen zu vermeiden.',
            'line7' => 'Bei Fragen steht Ihnen unser Support-Team gerne zur Verfügung.',
            'line8' => 'Wir freuen uns, Sie weiterhin unterstützen zu dürfen.',
        ],
    ],
  
    'master_subscription_expired_mail' => [
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Ihr Abonnement ist abgelaufen.',
            'line3' => 'Der Zugriff auf Ihre Abonnement-Funktionen wurde vorübergehend deaktiviert.',
            'line4' => 'Um unsere Dienste weiterhin ohne Unterbrechung nutzen zu können, verlängern Sie bitte Ihr Abonnement.',
            'line5' => 'Bei Fragen steht Ihnen unser Support-Team gerne zur Verfügung.',
        ],
    ],

    'master_subscription_cancelled_mail' => [
        'body' => [
            'line1' => 'Hallo :user_name,',
            'line2' => 'Ihr Abonnement wurde erfolgreich gekündigt.',
            'line3' => 'Sie haben weiterhin Zugriff auf Ihre Abonnement-Funktionen bis zum Ende Ihres aktuellen Abrechnungszeitraums.',
            'line4' => 'Falls Sie es sich anders überlegen, können Sie Ihr Abonnement jederzeit erneut aktivieren.',
        ],
    ],
    // 'scrapped_user' => [
    //     'subject' => 'Einladung zur Juste-Plattform',
    //     'body' => [
    //         // 'line1' => 'Hallo :user_name',
    //         'line1' => 'Hallo Benutzer',
    //         'line2' => 'Wir freuen uns, Sie zur Juste-Plattform einzuladen.',
    //         'line3' => 'Ihr Profil wurde als geeigneter Fachprofi für unsere Community identifiziert, und wir würden uns freuen, Sie bei uns zu haben.',
    //         'line4' => 'Sie können unsere App über die folgenden Links herunterladen:',
    //         'line5' => 'Android',
    //         'line6' => 'iOS',
    //     ]
    // ],

    // 'regards'   => 'Mit freundlichen Grüßen',
    // 'project_name' => 'Juste',

    'scrapped_user' => [
        'subject' => 'Einladung zu JUSTE',
        'body' => [
            'line1'  => 'Hallo',

            'line2'  => "Wir starten juste.ch, eine neue kostenlose mobile App, mit der Kunden schnell einen vertrauenswürdigen Fachmann in ihrer Nähe finden können – und die es Ihnen ermöglicht, mehr Anfragen zu erhalten, einfach.",

            'line3'  => 'Was juste.ch Ihnen bieten kann:',

            'line4'  => ' Erhöhte lokale Sichtbarkeit: Kunden finden Sie, wenn sie nach Ihren Dienstleistungen in Ihrer Region suchen',
            'line5'  => ' Mehr qualifizierte Anfragen: Kostenvoranschläge, Fragen, Termine',
            'line6'  => ' Direkter Kontakt: Sie wählen, wie Sie kontaktiert werden möchten (Anruf, Nachricht, usw.)',
            'line7'  => ' Ein vertrauenswürdiges Profil: Fotos, Dienstleistungen, Öffnungszeiten, Bewertungen (falls vorhanden)',
            'line8'  => ' Zeit sparen: Ihr Profil ist bereits vorausgefüllt',

            'line9'  => "Tatsächlich haben wir ein Profil in Ihrem Namen auf juste.ch erstellt, unter Verwendung öffentlich zugänglicher Informationen im Internet (Website, Verzeichnisse, Unternehmensseiten, usw.).",

            'line10' => 'Überprüfen und aktivieren Sie Ihr Profil in nur 2 Minuten:',

            'line11' => 'Greifen Sie auf Ihr Profil zu',
            'line12' => 'Bestätigen Sie Ihre Informationen (Tätigkeit, Region, Öffnungszeiten, Telefonnummer),',
            'line13' => 'Fügen Sie Fotos/Dienstleistungen hinzu,',
            'line14' => 'Wählen Sie, wie Sie kontaktiert werden möchten.',

            'line15' => 'Über Ihre Daten',
            'line16' => 'Wir verwenden nur bereits öffentlich zugängliche Informationen und Sie behalten jederzeit die Kontrolle (Zugriff, Berichtigung, Löschung).',

            'line17' => 'Laden Sie die App herunter:',
            'line18' => 'Datenschutzerklärung',

            'line19' => "Sie möchten nicht auf juste.ch erscheinen?",
            'line20' => 'Kein Problem: Folgen Sie dem Löschlink.',
            'line21' => 'Bis bald auf juste.ch 😊'
        ],
    ],
    'contact_us' => [
        'subject' => 'Neue Kontaktanfrage',

        'body' => [
            'line1' => 'Hallo',
            'line2' => 'Sie haben eine neue Anfrage über das JUSTE Kontaktformular erhalten.',
            'line3' => 'Diese Nachricht wurde gesendet am',
            'line4' => 'um',
            'line5' => 'Kundeninformationen:',
            'line6' => 'Name',
            'line7' => 'E-Mail',
            'line8' => 'Telefonnummer',
            'line9' => 'Nachricht des Kunden:',
            'line10' => 'Keine Nachricht angegeben.',
            'line11' => 'Nächster Schritt:',
            'line12' => 'Sie können direkt auf diese E-Mail antworten, um dem Kunden zu antworten.',
            'line13' => 'Vielen Dank,',
            'line14' => 'Das',
            'line15' => 'Team'
        ]
    ],

    'project_name' => 'JUSTE.CH',
    'regards' => 'Freundliche Grüße',
    'copyright' => 'Alle Rechte vorbehalten von',


];
?>
