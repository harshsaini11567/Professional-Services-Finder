<?php

return [

    'crud'=>[
        'add_record'    => 'Ajouté avec succès !',
        'update_record' => 'Mis à jour avec succès !',
        'delete_record' => 'Cet enregistrement a été supprimé avec succès !',
        'restore_record'=> 'Cet enregistrement a été restauré avec succès !',
        'merge_record'  => 'Cet enregistrement a été fusionné avec succès !',
        'approve_record'=> 'Enregistrement approuvé avec succès !',
        'status_update' => 'Statut mis à jour avec succès !',

        'subscription_plan_taken' => 'Le plan d’abonnement ne peut pas être supprimé car il est déjà utilisé par des utilisateurs.',

        'profile' => [
            'remove_image' => 'Image de profil supprimée avec succès',
            'remove_image_not_found' => 'Image de profil introuvable',
            'onceClickedRecordDeleted' => 'Voulez-vous vraiment supprimer l’image de profil ?'
        ]
    ],

    'account_deactivate' => 'Votre compte a été désactivé.',
    'access_denied'      => 'Accès refusé. Vous n’êtes pas autorisé à vous connecter ici.',
    'account_ban'        => 'Votre compte a été banni. Veuillez contacter l’administrateur.',
    'account_approval'   => 'Votre compte n’est pas approuvé. Veuillez attendre l’approbation de l’administrateur.',

    'unable_to_add_blank_field' => 'Désolé, impossible d’ajouter un champ vide dans',
    'data_already_exists' => 'Désolé, vous ne pouvez pas créer un nouveau avec le même nom. Utilisez l’existant.',
    'socail_user_not_found' => 'Compte utilisateur social introuvable. Veuillez vous inscrire',

    'areYouSure'=>'Êtes-vous sûr de vouloir supprimer cet enregistrement ?',
    'areYouSureapprove'=>'Êtes-vous sûr de vouloir approuver cet enregistrement ?',
    'areYouSurerestore'=>'Êtes-vous sûr de vouloir restaurer cette base de données ? Cela supprimera votre base actuelle.',
    'deletetitle'=>'Confirmation de suppression',
    'restoretitle'=>'Confirmation de restauration',
    'approvaltitle'=>'Confirmation d’approbation',
    'areYouSureRestore'=>'Êtes-vous sûr de vouloir restaurer cet enregistrement ?',
    'error_message'   => 'Une erreur est survenue... veuillez réessayer plus tard !',
    'has_service_error' => 'Impossible de supprimer cette catégorie de service car elle est associée à un service.',
    'no_record_found' => 'Aucun enregistrement trouvé !',
    'suspened'=> "Votre compte a été suspendu !",
    'invalid_email'=>'Email invalide',
    'invalid_otp'=>'OTP invalide',
    'invalid_pin'=>'Code PIN invalide',
    'wrong_credentials'=>'Ces identifiants ne correspondent pas à nos enregistrements !',
    'not_activate'=>'Votre compte n’est pas activé.',
    'otp_sent_email'=>'Nous avons envoyé un OTP sur votre email enregistré',
    'expire_otp'=> 'L’OTP a expiré',
    'verified_otp'=> 'OTP vérifié avec succès.',
    'invalid_token_email'=> 'Jeton ou email invalide !',
    'success'=>'Succès',
    'register_success' => 'Votre compte a été créé avec succès ! Veuillez attendre l’approbation !',
    'login_success'=>'Connexion réussie !',
    'logout_confirmation' => 'Êtes-vous sûr de vouloir vous déconnecter ?',
    'logout_success'=>'Déconnexion réussie !',
    'logout_fail'=>'Échec de la déconnexion, veuillez réessayer !',
    'warning_select_record'=> 'Veuillez sélectionner au moins un enregistrement',
    'required_role'=> "L’utilisateur avec l’email spécifié n’a pas le rôle requis.",

    'invalid_token'                 => 'Votre jeton d’accès a expiré. Veuillez vous reconnecter.',
    'not_authorized'                => 'Non autorisé à accéder à cette ressource',
    'not_found'                     => 'Introuvable !',
    'endpoint_not_found'            => 'Point de terminaison introuvable',
    'resource_not_found'            => 'Ressource introuvable',
    'token_invalid'                 => 'Jeton invalide',
    'unexpected'                    => 'Exception inattendue. Réessayez plus tard',

    'data_retrieved_successfully'   => 'Données récupérées avec succès',
    'record_retrieved_successfully' => 'Enregistrement récupéré avec succès',
    'record_created_successfully'   => 'Enregistrement créé avec succès',
    'record_updated_successfully'   => 'Enregistrement mis à jour avec succès',
    'record_deleted_successfully'   => 'Enregistrement supprimé avec succès',
    'password_updated_successfully' => 'Mot de passe mis à jour avec succès',
    'old_password_incorrect'        => 'Ancien mot de passe incorrect',
    'profile_updated_successfully'  => 'Profil mis à jour avec succès',
    'user_account_deactivate'       => 'Votre compte a été désactivé. Veuillez contacter l’administrateur.',

    'contact' => [
        'store' => [
            'success' => "Votre message a été envoyé avec succès. Nous vous répondrons dès que possible."
        ]
    ],
    'rating' => [
        'store' => [
            'success' => "Votre avis a été soumis avec succès. Nous vous remercions de nous aider à améliorer notre service."
        ]
    ],

    'notification'=>[
        'not_found' => 'Notification introuvable',
        'mark_as_read' => 'Notification marquée comme lue',
        'no_notification'=>'Aucune notification à effacer !',
        'clear_notification' => 'Toutes les notifications ont été effacées',
        'delete'             => 'Notification supprimée avec succès !',
    ],

    'warning_messages' => [
        'milestone_not_selected' => "Veuillez sélectionner un jalon"
    ],

    'register_messages' => [
        'send_otp' => "Otp envoyé pour vérifier le numéro de téléphone. Il expirera après 5 minutes",
        'otp_expired' => "Otp expiré",
        'otp_invalid' => "OTP invalide",
        'success' => "Utilisateur enregistré avec succès",
        'otp_verified' => "Otp vérifié avec succès",
    ],

    'gender'=> [
        'male' => 'Homme',
        'female' => 'Femme',
        'other' => 'Autre'
    ],

    'price_type' => [
        'hourly' => 'Horaire',
        'daily' => 'Quotidien',
    ],  

    'crud'=>[
        'cannot_delete_attached' => 'Impossible de supprimer cet enregistrement car il est associé à d\'autres enregistrements.',
    ],

    'professional_have_portfolio' => 'Seuls les professionnels ont des portfolios.',
    'portfolio_updated' => 'Portfolio mis à jour avec succès.',
    'portfolio_match_des' => 'Le nombre de fichiers du portfolio doit correspondre au nombre de descriptions.',
    'language_update' => 'Langue mise à jour avec succès.',
    'unautherized_role' => 'Rôle non autorisé',

    'availability_saved_successfully' => 'Disponibilité enregistrée avec succès.',
    'only_professionals_can_see_availability' => 'Seuls les professionnels peuvent voir leur disponibilité dans le profil.',
    'availability_not_found' => 'Disponibilité introuvable.',

    'invalid_booking_id' => 'ID de réservation invalide.',
    'booking_not_found' => 'Réservation introuvable.',
    'no_role_assigned' => 'Aucun rôle assigné à l’utilisateur.',
    'booking_already_canceled' => 'La réservation est déjà annulée. Changement de statut non autorisé.',
    'invalid_status' => 'Statut invalide fourni.',
    'customer_cancel_only' => 'Seuls les clients peuvent annuler des réservations.',
    'booking_status_updated' => "Statut de réservation mis à jour en ':status' avec succès.",
    'unexpected_error' => 'Une erreur inattendue est survenue.',
    'only_professional_access' => 'Seuls les professionnels peuvent accéder à cette ressource.',
    'professional_not_found' => 'Professionnel introuvable.',
    "not_allow_login_wrong"=> "Le type de compte sélectionné ne correspond pas à vos identifiants. Veuillez vérifier et réessayer.",
    'subscription_payment_added' => 'Abonnement et paiement ajoutés avec succès',

    'notifications' => [
        'notification_all_read' => 'Toutes les notifications ont été marquées comme lues.',
        'notification_read' => 'Notification marquée comme lue.',
        'notification_already_read' => 'Notification déjà lue.',
        'all_notifications_already_read' => 'Toutes les notifications sont déjà lues.',

        'message_notification_title' => 'Message',
        'message_notification_body' => 'Vous avez un nouveau message de :sender',

        'review_notification_title' => 'Nouvel avis reçu',
        'review_notification_body' => 'Vous avez reçu un nouvel avis de :sender',

        'favorite_notification_title' => 'Ajouté aux favoris',
        'favorite_notification_body' => 'Le client :customer vous a ajouté à sa liste de favoris.',

        'profile_view_notification_title' => 'Profil consulté',
        'profile_view_notification_body' => 'Quelqu’un a consulté votre profil.',

        'request_notification_title' => 'Nouvelle demande reçue',
        'request_notification_body' => 'Vous avez une nouvelle demande de :sender.',

        'specialty_notification_title' => 'Nouvelle spécialité ajoutée',
        'specialty_notification_body' => 'Une nouvelle spécialité :name a été ajoutée au système.',

        'specialty_request_accepted_title' => 'Demande de spécialité acceptée',
        'specialty_request_accepted_body' => 'La spécialité ":name" a été acceptée et ajoutée au système.',

        'specialty_added_by_master_notification_title' => 'Spécialité ajoutée par le maître',
        'specialty_added_by_master_notification_body' => 'Un maître a ajouté la spécialité ":name" que vous avez demandée.',

        'professional_notification_title' => 'Nouvel abonnement professionnel',
        'professional_notification_body'  => 'Le professionnel :customer vient de s’abonner à un nouveau plan.',
        
        'review_reminder_title' => 'Partagez votre avis !',
        'review_reminder_1_hour' => 'Veuillez prendre un moment pour évaluer votre récente réservation terminée il y a environ une heure.',
        'review_reminder_24_hours' => 'Veuillez prendre un moment pour évaluer votre réservation terminée il y a environ un jour.',
        'review_reminder_3_days' => 'Veuillez prendre un moment pour évaluer votre réservation terminée il y a trois jours.',
        'review_reminder_7_days' => 'Veuillez prendre un moment pour évaluer votre réservation terminée il y a une semaine.',

        'ticket_notification_title' => 'Vous avez une nouvelle réponse à votre ticket',
        'ticket_notification_body' => 'Vous avez une nouvelle réponse du support sur le ticket :ticket_number.',

        'all_notifications_marked_read' => 'Toutes les notifications ont été marquées comme lues.',

        // MISSING TRANSLATIONS IN FRENCH
        'professional_new_booking_request_notification_title' => 'Nouvelle demande de réservation reçue !',
        'professional_new_booking_request_notification_body' =>
        'Vous avez une nouvelle demande de service de la part de :customer_name pour :service le :date à :time. Veuillez consulter les détails et confirmer ou refuser la réservation rapidement.',

        // notify customer for booking canceled by professional
        'customer_booking_canceled_by_pro_title' => 'Service annulé',
        'customer_booking_canceled_by_pro_body' =>
        'Votre service avec :professional_name a été annulé. Vous pouvez réserver à nouveau à tout moment depuis votre tableau de bord.',

        // notify professional for booking canceled by customer
        'professional_booking_canceled_by_customer_title' => 'Service annulé',
        'professional_booking_canceled_by_customer_body' =>
        'Le service avec :customer_name a été annulé.',

        // notify customer for booking confirmation by professional
        'customer_booking_confirmed_by_pro_title' => 'Réservation confirmée !',
        'customer_booking_confirmed_by_pro_body' =>
        'Votre réservation avec :professional_name est confirmée pour le :date à :time. Détendez-vous — nous nous occupons du reste !',

    ],

    'receiver_not_found' => 'Utilisateur destinataire introuvable.',
    'message_send' => 'Message envoyé avec succès',
    'message_delete' => 'Message supprimé avec succès',
    'message_already_deleted' => 'Message déjà supprimé par vous.',
    'block_conversation' => 'Conversation bloquée',
    'unblock_conversation' => 'Conversation débloquée',
    'delete_conversation' => 'Conversation supprimée avec succès',
    'conversation_not_found'  => 'Conversation introuvable.',
    'report_created'    => 'Rapport créé.',
    'customer_can_report' => 'Seuls les clients peuvent signaler les professionnels.',
    'customer_can_block' => 'Seuls les clients peuvent bloquer les professionnels.',
    'customer_can_view_professional' => 'Seuls les clients peuvent voir les détails des professionnels.',
    'you_can_only_review_professionals' => 'Vous ne pouvez évaluer que les utilisateurs ayant un rôle professionnel.',
    'you_have_already_reviewed_this_professional' => 'Vous avez déjà évalué ce professionnel.',
    'invalid_registration_step' => 'Étape d’inscription invalide.',
    'no_valid_participant' => 'Aucun participant valide trouvé dans cette conversation.',
    'professional_availability_see' => 'Seuls les professionnels peuvent voir leur disponibilité dans le profil.',
    'review_not_found' => 'Avis introuvable.',
    'not_authorized_update_review' => 'Vous n’êtes pas autorisé à mettre à jour cet avis.',
    'not_authorized_delete_review' => 'Vous n’êtes pas autorisé à supprimer cet avis.',
    'professional_can_report' => 'Seuls les professionnels peuvent signaler des avis.',
    'professional_can_buy_plan' => 'Seuls les professionnels peuvent acheter des abonnements.',
    'no_subscription_history' => 'Aucun historique d’abonnement trouvé.',
    'login_to_upgrade_subscription' => 'Vous devez être connecté pour mettre à niveau un abonnement.',
    'login_to_renew_subscription' => 'Vous devez être connecté pour renouveler un abonnement.',
    'not_subscribed' => 'Aucun abonnement trouvé.',
    'subscription_auto_renew'=> 'L’abonnement est déjà configuré pour le renouvellement automatique.',
    'subscription_already_cancelled' => 'Abonnement déjà annulé.',
    'subscription_cancelled' => 'Abonnement annulé avec succès.',
    'review_report_success' => 'Avis signalé avec succès.',
    'review_delete_success' => 'Avis supprimé avec succès.',
    'review_update_success' => 'Avis mis à jour avec succès.',
    'payment_method_updated' => 'Méthode de paiement par défaut mise à jour',
    'payment_not_found' => 'Méthode de paiement non trouvée',
    'payment_removed_success' => 'Méthode de paiement supprimée avec succès',
    'account_delete' => 'Compte supprimé avec succès',
    'account_not_found' => 'Compte introuvable',
    'messageSubmitted' => 'Message soumis avec succès.',
    'ticket_closed' => 'Ce ticket est fermé et ne peut pas être rouvert.',
    'ticket_not_found' => 'Ticket non trouvé.',
    'basic_plan_name' => 'Forfait Basique',
    'basic_plan_des'  => '<p>Inscription dans l’annuaire des services<br>Réponses clients limitées</p>',
    
    'scrapped_professional_removed' => 'Vous avez refusé l’invitation avec succès.',
    'scrapped_professional_not_found' => 'Cette invitation n’est plus disponible ou a déjà été traitée.',
    'redirect_invitation_message' => 'Vous serez redirigé sous peu. Veuillez ne pas actualiser cette page.',

];
