<?php

namespace App\Domains\Api\Subscription\Controllers;

use App\Domains\Core\Plan\Models\PaymentMethod;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class PaymentMethodController extends APIController
{
    public function list(Request $request)
    {
        try {
            $user = $request->user();

            $paymentMethods = PaymentMethod::where('user_id', $user->id)->get()
            ->map(function($paymentMethod){
                return [
                    'id' => $paymentMethod->id,
                    'type' => $paymentMethod->type,
                    'stripe_payment_method_id' => $paymentMethod->stripe_payment_method_id,
                    'card_brand' => $paymentMethod->card_brand,
                    'card_last4' => $paymentMethod->card_last4,
                    'expiry_month' => $paymentMethod->expiry_month,
                    'expiry_year' => $paymentMethod->expiry_year,
                    'is_default' => $paymentMethod->is_default ?? 0
                ];
            });
            
            return $this->apiSuccess(['payment_methods' => $paymentMethods]);
        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function createSetupIntent(Request $request)
    {
        try {
            $user = $request->user();
            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

            $stripeCustomerId = $user->stripe_customer_id;
            if(empty($stripeCustomerId)){
                $customer = $stripe->customers->create([
                    'name'  => $user->name,
                    'email' => $user->email,
                    'metadata' => [
                        'user_id' => $user->id
                    ]
                ]);
                $stripeCustomerId = $customer->id;
            }

            $paymentType = $request->payment_type; 
            if ($paymentType === 'twint') {
                // Twint requires CHF
                $amount = $request->amount; // in cents (e.g. 1000 = 10 CHF)

                $paymentIntent = $stripe->paymentIntents->create([
                    'amount' => $amount,
                    'currency' => 'chf',
                    'customer' => $stripeCustomerId,
                    'payment_method_types' => ['twint'],
                    'metadata' => [
                        'user_id' => $user->id,
                        'type' => 'twint_payment'
                    ],
                ]);

                $clientSecret = $paymentIntent->client_secret;
            } else {
                // Create SetupIntent for card or Twint
                $setupIntent = $stripe->setupIntents->create([
                    'customer' => $stripeCustomerId,
                    'payment_method_types' => ['card', 'twint'],
                ]);
                
                $clientSecret = $setupIntent->client_secret;
            }

            return $this->apiSuccess(['client_secret' => $clientSecret]);
        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }

    public function savePaymentMethod(Request $request)
    {
        $request->validate([
            'type' => 'required|in:card,twint',
            'payment_method_id' => 'required|string',
            'is_default' => 'sometimes|boolean',
        ],[],[
            'type' => trans('cruds.api.type'),
            'payment_method_id' => trans('cruds.api.payment_id'),
            'is_default' => trans('cruds.api.is_default'),
        ]);

        DB::beginTransaction();
        try {
            $user = $request->user();
            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

            if (empty($user->stripe_user_id)) {
                $customer = $stripe->customers->create([
                    'email' => $user->email,
                    'name'  => $user->name ?? 'Customer ' . $user->id,
                    'metadata' => [
                        'user_id' => $user->id
                    ]
                ]);

                $user->stripe_user_id = $customer->id;
                $user->save();
            }

            $stripePaymentMethod = $stripe->paymentMethods->retrieve($request->payment_method_id);
            $paymentMethod = PaymentMethod::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'stripe_payment_method_id' => $request->payment_method_id,
                'card_brand' => $stripePaymentMethod->card->brand,
                'card_last4' => $stripePaymentMethod->card->last4,
                'expiry_month' => $stripePaymentMethod->card->exp_month,
                'expiry_year' => $stripePaymentMethod->card->exp_year,
                'is_default' => $request->is_default ?? true,
            ]);

            // Attach to Stripe customer
            if (empty($stripePaymentMethod->customer)) {
                $stripe->paymentMethods->attach($request->payment_method_id, [
                    'customer' => $user->stripe_user_id,
                ]);
            }

            // Set as default if needed
            $isDefault = $request->is_default ?? true;
            if($isDefault){
                $stripe->customers->update($user->stripe_user_id, [
                    'invoice_settings' => ['default_payment_method' => $request->payment_method_id]
                ]);
                // PaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);
            }
            DB::commit();
            
            return $this->apiSuccess(['payment_method' => $paymentMethod]);
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            return $this->apiError(trans('messages.error_message'), 500);
        }
        
    }

    public function setDefault(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:payment_methods,id',
        ]);

        DB::beginTransaction();
        try {
            $user = $request->user();
            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

            PaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);

            $paymentMethod = PaymentMethod::findOrFail($request->id);
            $paymentMethod->update(['is_default' => true]);

            $stripe->customers->update($user->stripe_user_id, [
                'invoice_settings' => ['default_payment_method' => $paymentMethod->stripe_payment_method_id]
            ]);

            DB::commit();
            
            return $this->apiSuccess([], trans('messages.payment_method_updated'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'), 500);
        }
        
    }

    public function remove($id)
    {
        DB::beginTransaction();
        try {
            $paymentMethod = PaymentMethod::findOrFail($id);
            if(!$paymentMethod){
                return $this->apiError(trans('messages.payment_not_found'), 'payment_method_not_found', [], 500);
            }
            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));
            $stripe->paymentMethods->detach($paymentMethod->stripe_payment_method_id);
            $paymentMethod->delete();

            DB::commit();
            
            return $this->apiSuccess([], trans('messages.payment_removed_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }
}
