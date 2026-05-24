<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\Plan\Models\Plan;
use Stripe\Stripe;
use Stripe\Price;
use Stripe\Product;

class PlanSeeder extends Seeder
{
    public function run()
    {
        DB::table('user_subscriptions')->delete();
        DB::table('plan_translations')->delete();
        DB::table('plans')->delete();
        $currency = config('constant.currency', 'CHF');
        $languages = array_keys(config('constant.languages')); // ['en','fr','de','it']

        Stripe::setApiKey(config('stripe.secret_key'));

        /*
        |--------------------------------------------------------------------------
        | SILVER PLAN
        |--------------------------------------------------------------------------
        */
        $silverProduct = Product::create(['name' => 'Silver Plan']);

        $silverPrice = Price::create([
            'unit_amount' => 9900, // 99.00 CHF
            'currency' => $currency,
            'recurring' => ['interval' => 'month'],
            'product' => $silverProduct->id,
        ]);


        $silverPlan = Plan::create([
            'price' => 99,
            'currency' => $currency,
            'stripe_product_id' => $silverProduct->id,
            'stripe_price_id' => $silverPrice->id,
            'is_active' => true,
            'plan_slug' => 'silver_plan',
        ]);

        foreach ($languages as $locale) {
            DB::table('plan_translations')->insert([
                'plan_id' => $silverPlan->id,
                'locale' => $locale,
                'name' => match ($locale) {
                    'fr' => 'Argent',
                    'de' => 'Silber',
                    'it' => 'Argento',
                    default => 'Silver',
                },
                'description' => match ($locale) {
                    'fr' => '<p>R&eacute;f&eacute;rencement dans l&rsquo;annuaire des services<br>Profil mis en avant<br>R&eacute;ponses clients illimit&eacute;es<br>Publier des offres sp&eacute;ciales</p>',
                    'de' => '<p>Eintrag im Dienstleistungsverzeichnis<br>Hervorgehobenes Profil<br>Unbegrenzte Kundenantworten<br>Sonderangebote ver&ouml;ffentlichen</p>',
                    'it' => '<p>Inserimento nella directory dei servizi<br>Profilo in evidenza<br>Risposte clienti illimitate<br>Pubblica offerte special</p>',
                    default => '<p>Listing in service directory<br>Highlighted profile listing<br>Unlimited customer responses<br>Publish special offer</p>',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | GOLD PLAN
        |--------------------------------------------------------------------------
        */
        $goldProduct = Product::create(['name' => 'Gold Plan']);

        $goldPrice = Price::create([
            'unit_amount' => 19900, // 199.00 CHF
            'currency' => $currency,
            'recurring' => ['interval' => 'month'],
            'product' => $goldProduct->id,
        ]);

        $goldPlan = Plan::create([
            'price' => 199,
            'currency' => $currency,
            'stripe_product_id' => $goldProduct->id,
            'stripe_price_id' => $goldPrice->id,
            'is_active' => true,
            'plan_slug' => 'gold_plan',
        ]);

        foreach ($languages as $locale) {
            DB::table('plan_translations')->insert([
                'plan_id' => $goldPlan->id,
                'locale' => $locale,
                'name' => match ($locale) {
                    'fr' => 'Or',
                    'de' => 'Gold',
                    'it' => 'Oro',
                    default => 'Gold',
                },
                'description' => match ($locale) {
                    'fr' => '<p>R&eacute;f&eacute;rencement dans l&rsquo;annuaire des services<br>Profil mis en avant<br>R&eacute;ponses clients illimit&eacute;es<br>Publier des offres sp&eacute;ciales<br>Appara&icirc;tre en haut des r&eacute;sultats de recherche<br>Visibilit&eacute; renforc&eacute;e sur la page d&rsquo;accueil</p>',
                    'de' => '<p>Eintrag im Dienstleistungsverzeichnis<br>Hervorgehobenes Profil<br>Unbegrenzte Kundenantworten<br>Sonderangebote ver&ouml;ffentlichen<br>Ganz oben in den Suchergebnissen erscheinen<br>Erh&ouml;hte Sichtbarkeit auf der Startseite</p>',
                    'it' => '<p>Inserimento nella directory dei servizi<br>Profilo in evidenza<br>Risposte clienti illimitate<br>Pubblica offerte speciali<br>Appari nei risultati di ricerca principali<br>Maggiore visibilit&agrave; nella homepage</p>',
                    default => '<p>Listing in service directory<br>Highlighted profile listing<br>Unlimited customer responses<br>Publish special offer<br>Appear in top search listing<br>Boosted visibility on home page</p>',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Silver and Gold plans with translations seeded successfully!');
    }
}
