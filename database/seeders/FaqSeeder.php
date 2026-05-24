<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Domains\Core\Faq\Models\Faq;
use App\Domains\Core\Faq\Models\FaqTranslation;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'en' => [
                    'question' => 'What is JUSTE?',
                    'answer' => 'JUSTE is a mobile app that helps customers find professional services nearby and allows professionals to manage their services and clients efficiently.',
                ],
                'fr' => [
                    'question' => 'Qu\'est-ce que JUSTE ?',
                    'answer' => 'JUSTE est une application mobile qui aide les clients à trouver des services professionnels à proximité et permet aux professionnels de gérer leurs services et clients efficacement.',
                ],
                'de' => [
                    'question' => 'Was ist JUSTE?',
                    'answer' => 'JUSTE ist eine mobile App, die Kunden hilft, professionelle Dienstleistungen in der Nähe zu finden, und es Fachleuten ermöglicht, ihre Dienstleistungen und Kunden effizient zu verwalten.',
                ],
                'it' => [
                    'question' => 'Cos\'è JUSTE?',
                    'answer' => 'JUSTE è un\'app mobile che aiuta i clienti a trovare servizi professionali nelle vicinanze e consente ai professionisti di gestire efficacemente i loro servizi e clienti.',
                ],
            ],
            [
                'en' => [
                    'question' => 'On which platforms is JUSTE available?',
                    'answer' => 'JUSTE is available for both iOS and Android.',
                ],
                'fr' => [
                    'question' => 'Sur quelles plateformes JUSTE est-il disponible ?',
                    'answer' => 'JUSTE est disponible sur iOS et Android.',
                ],
                'de' => [
                    'question' => 'Auf welchen Plattformen ist JUSTE verfügbar?',
                    'answer' => 'JUSTE ist sowohl für iOS als auch für Android verfügbar.',
                ],
                'it' => [
                    'question' => 'Su quali piattaforme è disponibile JUSTE?',
                    'answer' => 'JUSTE è disponibile sia per iOS che per Android.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How do I register as a customer?',
                    'answer' => 'You can register using your email or sign in with Google. After registration, verify your email to activate your account.',
                ],
                'fr' => [
                    'question' => 'Comment s\'inscrire en tant que client ?',
                    'answer' => 'Vous pouvez vous inscrire avec votre e-mail ou vous connecter via Google. Après l\'inscription, vérifiez votre e-mail pour activer votre compte.',
                ],
                'de' => [
                    'question' => 'Wie registriere ich mich als Kunde?',
                    'answer' => 'Sie können sich mit Ihrer E-Mail registrieren oder sich über Google anmelden. Nach der Registrierung bestätigen Sie Ihre E-Mail, um Ihr Konto zu aktivieren.',
                ],
                'it' => [
                    'question' => 'Come ci si registra come cliente?',
                    'answer' => 'Puoi registrarti usando la tua email o accedere con Google. Dopo la registrazione, verifica la tua email per attivare il tuo account.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How can I find experts?',
                    'answer' => 'Search by name, keyword, category, city, or current location. Apply filters for ratings, cost, and availability.',
                ],
                'fr' => [
                    'question' => 'Comment trouver des experts ?',
                    'answer' => 'Recherchez par nom, mot-clé, catégorie, ville ou position actuelle. Appliquez des filtres pour les évaluations, le coût et la disponibilité.',
                ],
                'de' => [
                    'question' => 'Wie finde ich Experten?',
                    'answer' => 'Suche nach Name, Stichwort, Kategorie, Stadt oder aktuellem Standort. Verwenden Sie Filter für Bewertungen, Kosten und Verfügbarkeit.',
                ],
                'it' => [
                    'question' => 'Come posso trovare esperti?',
                    'answer' => 'Cerca per nome, parola chiave, categoria, città o posizione attuale. Applica filtri per valutazioni, costo e disponibilità.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How do I bookmark a professional?',
                    'answer' => 'On a professional’s profile, tap the “Bookmark” icon to save them. Access saved professionals in “My Favourites.”',
                ],
                'fr' => [
                    'question' => 'Comment mettre un professionnel en favoris ?',
                    'answer' => 'Sur le profil d\'un professionnel, appuyez sur l\'icône « Favoris » pour le sauvegarder. Accédez aux professionnels sauvegardés dans « Mes favoris ».',
                ],
                'de' => [
                    'question' => 'Wie markiere ich einen Fachmann als Favoriten?',
                    'answer' => 'Tippen Sie auf dem Profil eines Fachmanns auf das „Lesezeichen“-Symbol, um ihn zu speichern. Greifen Sie auf gespeicherte Fachleute unter „Meine Favoriten“ zu.',
                ],
                'it' => [
                    'question' => 'Come salvare un professionista tra i preferiti?',
                    'answer' => 'Sul profilo di un professionista, tocca l\'icona “Preferiti” per salvarlo. Accedi ai professionisti salvati in “I miei preferiti”.',
                ],
            ],
            [
                'en' => [
                    'question' => 'Can I communicate with professionals through the app?',
                    'answer' => 'Yes, use the in-app chat to message professionals. Contact details are visible if enabled by the professional.',
                ],
                'fr' => [
                    'question' => 'Puis-je communiquer avec les professionnels via l\'application ?',
                    'answer' => 'Oui, utilisez le chat intégré pour envoyer des messages aux professionnels. Les coordonnées sont visibles si activées par le professionnel.',
                ],
                'de' => [
                    'question' => 'Kann ich über die App mit Fachleuten kommunizieren?',
                    'answer' => 'Ja, verwenden Sie den In-App-Chat, um Fachleute zu kontaktieren. Kontaktdaten werden angezeigt, wenn sie vom Fachmann aktiviert wurden.',
                ],
                'it' => [
                    'question' => 'Posso comunicare con i professionisti tramite l\'app?',
                    'answer' => 'Sì, utilizza la chat integrata per inviare messaggi ai professionisti. I contatti sono visibili se abilitati dal professionista.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How can I leave a review?',
                    'answer' => 'After a service is completed, go to the professional’s profile to rate and write a review. You can edit or delete your review anytime.',
                ],
                'fr' => [
                    'question' => 'Comment laisser un avis ?',
                    'answer' => 'Après la prestation d’un service, rendez-vous sur le profil du professionnel pour noter et rédiger un avis. Vous pouvez modifier ou supprimer votre avis à tout moment.',
                ],
                'de' => [
                    'question' => 'Wie kann ich eine Bewertung abgeben?',
                    'answer' => 'Nach Abschluss einer Dienstleistung gehen Sie zum Profil des Fachmanns, um eine Bewertung zu hinterlassen. Sie können Ihre Bewertung jederzeit bearbeiten oder löschen.',
                ],
                'it' => [
                    'question' => 'Come posso lasciare una recensione?',
                    'answer' => 'Dopo il completamento di un servizio, vai al profilo del professionista per valutare e scrivere una recensione. Puoi modificare o eliminare la tua recensione in qualsiasi momento.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How do I register as a professional?',
                    'answer' => 'Register using your email or Google account, and verify your email to activate your account.',
                ],
                'fr' => [
                    'question' => 'Comment s\'inscrire en tant que professionnel ?',
                    'answer' => 'Inscrivez-vous avec votre e-mail ou votre compte Google, puis vérifiez votre e-mail pour activer votre compte.',
                ],
                'de' => [
                    'question' => 'Wie registriere ich mich als Fachmann?',
                    'answer' => 'Registrieren Sie sich mit Ihrer E-Mail oder Ihrem Google-Konto und bestätigen Sie Ihre E-Mail, um Ihr Konto zu aktivieren.',
                ],
                'it' => [
                    'question' => 'Come ci si registra come professionista?',
                    'answer' => 'Registrati usando la tua email o l\'account Google e verifica la tua email per attivare il tuo account.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How do I manage my services and pricing?',
                    'answer' => 'Add or update the list of services you offer, select hourly or daily rates, and specify your work location.',
                ],
                'fr' => [
                    'question' => 'Comment gérer mes services et tarifs ?',
                    'answer' => 'Ajoutez ou mettez à jour la liste des services que vous proposez, sélectionnez les tarifs horaires ou journaliers et précisez votre lieu de travail.',
                ],
                'de' => [
                    'question' => 'Wie verwalte ich meine Dienstleistungen und Preise?',
                    'answer' => 'Fügen Sie die Liste der angebotenen Dienstleistungen hinzu oder aktualisieren Sie sie, wählen Sie Stunden- oder Tagessätze und geben Sie Ihren Arbeitsort an.',
                ],
                'it' => [
                    'question' => 'Come gestisco i miei servizi e prezzi?',
                    'answer' => 'Aggiungi o aggiorna l\'elenco dei servizi offerti, seleziona le tariffe orarie o giornaliere e specifica la tua area di lavoro.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How can I communicate with customers?',
                    'answer' => 'Use the in-app chat to respond to enquiries, send quotes, or answer questions. Share contact details optionally.',
                ],
                'fr' => [
                    'question' => 'Comment communiquer avec les clients ?',
                    'answer' => 'Utilisez le chat intégré pour répondre aux demandes, envoyer des devis ou répondre aux questions. Partagez les coordonnées si vous le souhaitez.',
                ],
                'de' => [
                    'question' => 'Wie kann ich mit Kunden kommunizieren?',
                    'answer' => 'Verwenden Sie den In-App-Chat, um Anfragen zu beantworten, Angebote zu senden oder Fragen zu beantworten. Kontaktdaten können optional geteilt werden.',
                ],
                'it' => [
                    'question' => 'Come posso comunicare con i clienti?',
                    'answer' => 'Usa la chat in-app per rispondere alle richieste, inviare preventivi o rispondere alle domande. Condividi i tuoi contatti opzionalmente.',
                ],
            ],
            [
                'en' => [
                    'question' => 'What subscription plans are available?',
                    'answer' => 'Basic plan is free. Premium plan provides highlighted listing, appears first in searches, and allows unlimited responses. Payments can be made via Stripe or Razorpay.',
                ],
                'fr' => [
                    'question' => 'Quels plans d\'abonnement sont disponibles ?',
                    'answer' => 'Le plan Basic est gratuit. Le plan Premium offre un listing mis en avant, apparaît en premier dans les recherches et permet des réponses illimitées. Paiement via Stripe ou Razorpay.',
                ],
                'de' => [
                    'question' => 'Welche Abonnementpläne sind verfügbar?',
                    'answer' => 'Der Basisplan ist kostenlos. Der Premiumplan bietet hervorgehobene Einträge, erscheint zuerst in Suchergebnissen und ermöglicht unbegrenzte Antworten. Zahlungen über Stripe oder Razorpay.',
                ],
                'it' => [
                    'question' => 'Quali piani di abbonamento sono disponibili?',
                    'answer' => 'Il piano Basic è gratuito. Il piano Premium offre un posizionamento evidenziato, appare per primo nelle ricerche e consente risposte illimitate. Pagamenti tramite Stripe o Razorpay.',
                ],
            ],
            [
                'en' => [
                    'question' => 'How do I view analytics?',
                    'answer' => 'Access your dashboard to see profile views, enquiry volume, review ratings over time, and subscription status.',
                ],
                'fr' => [
                    'question' => 'Comment voir les analyses ?',
                    'answer' => 'Accédez à votre tableau de bord pour voir les vues de profil, le volume de demandes, les évaluations des avis au fil du temps et l’état de votre abonnement.',
                ],
                'de' => [
                    'question' => 'Wie kann ich Analysen einsehen?',
                    'answer' => 'Greifen Sie auf Ihr Dashboard zu, um Profilansichten, Anfragevolumen, Bewertungsdurchschnitt über die Zeit und Abonnementstatus zu sehen.',
                ],
                'it' => [
                    'question' => 'Come visualizzo le analisi?',
                    'answer' => 'Accedi al tuo dashboard per visualizzare le visualizzazioni del profilo, il volume delle richieste, le valutazioni delle recensioni nel tempo e lo stato dell\'abbonamento.',
                ],
            ],
        ];

        foreach ($faqs as $faqData) {
            $faq = Faq::create([
                'uuid' => Str::uuid(),
            ]);

            foreach (['en', 'fr', 'de', 'it'] as $locale) {
                FaqTranslation::create([
                    'faq_id' => $faq->id,
                    'locale' => $locale,
                    'question' => $faqData[$locale]['question'],
                    'answer' => $faqData[$locale]['answer'],
                ]);
            }
        }
    }
}
