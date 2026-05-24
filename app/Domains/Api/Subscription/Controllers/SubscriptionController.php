<?php

namespace App\Domains\Api\Subscription\Controllers;

use Carbon\Carbon;  
use Stripe\StripeClient;
use App\Http\Controllers\APIController;

use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Plan\Models\PaymentMethod;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\Subscription\Models\SubscriptionInvoice;

use App\Domains\Admin\Subscription\Mail\SubscriptionSuccessfulMail;
use App\Domains\Admin\Subscription\Mail\NewSubscriptionNotificationMail;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;



class SubscriptionController extends APIController
{
    public function history()
    {
        $user = Auth::user();
        
        $subscriptions = UserSubscription::where('user_id', $user->id)
            ->with(['plan', 'transactions'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($subscriptions->isEmpty()) {
            return $this->apiError(trans('messages.no_subscription_history'), 'no_subscription_history', [], 404);
        }

        $active = $subscriptions->filter(function ($subscription) {
            return $subscription->end_date >= now() && $subscription->status == 'active';
        })
        ->map(function ($subscription) {
            $transaction = $subscription->transactions->first(); // latest or only transaction
            $subscriptonInvoice = $subscription->subscriptonInvoice->first(); // latest or only transaction
            return [
                'subscription_id' => $subscription->id, 
                'plan_id'     => $subscription->plan_id,
                'plan_name'   => $subscription->plan?->name ?? '', // assuming `name` column in plans
                'plan_status' => $subscription->status,
                'plan_price'  => $transaction->amount,
                'payment_method' => $subscription->payment_method,
                'card_number' => $subscriptonInvoice?->paymentMethod?->card_last4 ?? null,
            ];
        })
        ->values();
        if ($active->isEmpty()) {
            $active = collect([
                [
                    'subscription_id' => 0,
                    'plan_id'         => 0,
                    'plan_name'       => 'Basic Plan',
                    'plan_status'     => 'active',
                    'plan_price'      => 0,
                    'price_type'      => 'free',
                    'card_number'     => null,
                ]
            ]);
        }
        $expired = $subscriptions->filter(function ($subscription) {
            return $subscription->status !== 'active';
        })
        ->map(function ($subscription) {
        
            $transaction = $subscription->transactions->first();
        
            $planEndDate = null;
        
            if ($subscription->status === 'expired' && $subscription->end_date) {
                $planEndDate = $subscription->end_date
                    ->format(config('constant.frontend_date_format.date_time'));
            } elseif ($subscription->canceled_at) {
                $planEndDate = $subscription->canceled_at
                    ->format(config('constant.frontend_date_format.date_time'));
            }
        
            return [
                'plan_id'        => $subscription->plan_id,
                'plan_name'      => $subscription->plan?->name ?? '',
                'plan_status'    => $subscription->status,
                'plan_price'     => $transaction?->amount ?? 0,
                'payment_method' => $subscription->payment_method,
                'plan_end_date'  => $planEndDate,
            ];
        })
        ->values();

        return $this->apiSuccess([
            'active_subscriptions' => $active,
            'expired_subscriptions' => $expired,    
        ]);
    }

    public function createStripeCustomer(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = $request->user();

            // if already exists
            if(!empty($user->stripe_user_id)){
                $stripeCustomerId = $user->stripe_user_id;
            } else {
                $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

                $customer = $stripe->customers->create([
                    'name'  => $user->name,
                    'email' => $user->email,
                    'metadata' => [
                        'user_id' => $user->id
                    ]
                ]);
                $stripeCustomerId = $customer->id;
            }

            // save in DB
            $user->update([
                'stripe_user_id' => $stripeCustomerId
            ]);

            return $this->apiSuccess(['stripe_customer_id' => $stripeCustomerId]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function createSubscription(Request $request)
    {
        $request->validate([
            'plan_id'        => ['required', 'exists:plans,id,deleted_at,NULL'],
            'payment_method_id' => ['required', 'string', 'max:255'],
        ],[],[
            'plan_id' => trans('cruds.api.plan_id'),
            'payment_method_id' => trans('cruds.api.payment_id'),
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();
            if (!$user) {
                return $this->apiError(trans('messages.professional_can_buy_plan'), 'professional_can_buy_plan', [], 403);
            }

            $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

            $plan = Plan::with('translations')->where('id', $request->plan_id)->firstOrFail();
            $paymentMethod = PaymentMethod::where('stripe_payment_method_id', $request->payment_method_id)->first();

            $planAlreadySubscribed = UserSubscription::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->where('end_date', '>=', now())
            ->whereStatus('active')
            ->with('plan.translation')
            ->exists();

            if($planAlreadySubscribed){
                return $this->apiError(trans('messages.already_subscribed_plan'), 'already_subscribed_plan', [], 403);
            }

            // Create subscription in Stripe
            $subscription = $stripe->subscriptions->create([
                'customer' => $user->stripe_user_id,
                'items' => [['price' => $plan->stripe_price_id]],
                'default_payment_method' => $request->payment_method_id,
                'trial_period_days' => 0, // ✅ ensures payment intent
                'expand' => ['latest_invoice.payment_intent'],
            ]);

            $invoice = $subscription->latest_invoice;

            if($invoice->status == 'paid'){

                $activeSubscription = UserSubscription::where('user_id', $user->id)
                    ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if ($activeSubscription) {

                      try {

                            if ($activeSubscription->payment_method === 'app_store') {

                                $activeSubscription->update([
                                    'status' => 'expired',
                                    'auto_renew' => 0,
                                    'end_date' => now(),
                                    'canceled_at' => now(),
                                ]);
                            }

                            // 🔵 If previous was Stripe (cancel ONLY that one)
                            elseif (
                                $activeSubscription->stripe_subscription_id &&
                                $activeSubscription->stripe_subscription_id !== $subscription->id
                            ) {

                                $stripe->subscriptions->cancel(
                                    $activeSubscription->stripe_subscription_id,
                                    []
                                );

                                $activeSubscription->update([
                                    'status' => 'cancelled',
                                    'auto_renew' => 0,
                                    'end_date' => now(),
                                    'canceled_at' => now(),
                                ]);
                            }

                        } catch (\Throwable $e) {

                            DB::rollBack();

                            return $this->apiError(
                                'Failed to cancel previous subscription.'
                            );
            }
                }


                
                // Make old subscription(s) expired in DB
                // UserSubscription::where('user_id', $user->id)->where('status', 'active')->update(['status' => 'cancelled', 'canceled_at' => now()]);

                // // Fetch all Stripe subscriptions for this customer
                // $allStripeSubscriptions = $stripe->subscriptions->all([
                //     'customer' => $user->stripe_user_id,
                //     'status' => 'all', // Fetch all statuses
                //     'limit' => 20,     // adjust if needed
                // ]);

                // // Cancel all old active subscriptions in Stripe
                // foreach ($allStripeSubscriptions->data as $stripeOldSubscription) {
                //     if($subscription->id != $stripeOldSubscription->id && $stripeOldSubscription->status === 'active') {
                //         $stripe->subscriptions->cancel($stripeOldSubscription->id);
                //     }
                // }

                $startDate = now();
                $endDate = now()->addDays(30); // adjust according to plan interval
                // Save subscription in DB
                $sub = UserSubscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'stripe_subscription_id' => $subscription->id,
                    'status' => 'active',
                    'start_date' => $startDate,
                    'plan_details' => $plan->toArray(),
                    'end_date' => $endDate, // adjust according to plan interval
                    'auto_renew' => true, // adjust according to plan interval
                    'payment_method' => 'stripe',
                ]);

                // Save invoice
                $subInvoice = SubscriptionInvoice::create([
                    'subscription_id' => $sub->id,
                    'payment_method_id' => $paymentMethod?->id,
                    'stripe_invoice_id' => $invoice->id,
                    'amount' => $invoice->amount_paid / 100,
                    'currency' => $invoice->currency,
                    'status' => $invoice->status,
                    'paid_at' => $invoice->status == 'paid' ? now() : null,
                    'due_date' => $invoice->due_date ? now()->parse($invoice->due_date) : null,
                ]);

                Transaction::create([
                    'user_id'         => $user->id,
                    'subscription_id' => $sub->id,
                    'plan_id'         => $plan->id,
                    'amount'          => $plan->price,
                    'currency'        => $plan->currency ?? config('constant.currency', 'CHF'),
                    'payment_status'  => 'paid',
                    'payment_method'  => 'stripe',
                    'payment_data'    => json_encode($subscription),
                    'user_data'       => $user->toArray(),
                    'plan_data'       => $plan->toArray(),
                ]);

                DB::commit();


                Mail::to($user->email)->send(
                    new SubscriptionSuccessfulMail(
                        $user,
                        $plan,
                        $request->billing_cycle,
                        $startDate,
                        $endDate,
                        $plan->price
                    )
                );

                $superAdmin = User::whereHas('roles', function ($query) {
                        $query->where('name', 'Super Admin');
                })->first();

                Mail::to($superAdmin['email'])->send(
                    new NewSubscriptionNotificationMail(
                        $superAdmin,
                        $user,
                        $plan,
                        $request->billing_cycle,
                        $startDate,
                        $endDate,
                        $plan->price
                    )
                );
               

                return $this->apiSuccess([
                    'subscription' => $sub,
                    'invoice' => $subInvoice
                ],
                trans('messages.subscription_payment_added'));
            } else {
                return $this->apiError(trans('messages.already_subscribed_plan'), 'already_subscribed_plan', [], 403);
            }
        } catch (\Throwable $th) {
            // dd($th);
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function createSubscriptionForTwint(Request $request)
    {
        $request->validate([
            'plan_id'        => ['required', 'exists:plans,id,deleted_at,NULL'],
            'response_data'        => ['required'],
        ],[],[
            'plan_id' => trans('cruds.api.plan_id'),
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();
            if (!$user) {
                return $this->apiError(trans('messages.professional_can_buy_plan'), 'professional_can_buy_plan', [], 403);
            }

            $paymentResponseData = json_decode($request->response_data, true);

            $plan = Plan::with('translations')->where('id', $request->plan_id)->firstOrFail();

            $planAlreadySubscribed = UserSubscription::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->where('end_date', '>=', now())
            ->whereStatus('active')
            ->with('plan.translation')
            ->exists();

            if($planAlreadySubscribed){
                return $this->apiError(trans('messages.already_subscribed_plan'), 'already_subscribed_plan', [], 403);
            }

            $status = $paymentResponseData['status'] ?? null;
            $paymentIntentId = $paymentResponseData['id'] ?? null;

            if($status == 'succeeded'){
                // Make old subscription(s) expired in DB
                // UserSubscription::where('user_id', $user->id)->where('status', 'active')->update(['status' => 'cancelled', 'canceled_at' => now()]);

                $activeSubscription = UserSubscription::where('user_id', $user->id)
                    ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if ($activeSubscription) {

                    try {

                        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET_KEY'));

                        // 🔵 If previous was Apple (cannot cancel via API)
                        if ($activeSubscription->payment_method === 'app_store') {

                            $activeSubscription->update([
                                'status' => 'cancelled',
                                'auto_renew' => 0,
                                'end_date' => now(),
                                'canceled_at' => now(),
                            ]);
                        }

                        elseif ($activeSubscription->stripe_subscription_id && $activeSubscription->payment_method === 'stripe') {

                            $stripe->subscriptions->cancel(
                                $activeSubscription->stripe_subscription_id,
                                []
                            );

                            $activeSubscription->update([
                                'status' => 'cancelled',
                                'auto_renew' => 0,
                                'end_date' => now(),
                                'canceled_at' => now(),
                            ]);
                        } else {
                            $activeSubscription->update([
                                'status' => 'expired',
                                'auto_renew' => 0,
                                'end_date' => now(),
                                'canceled_at' => now(),
                            ]);
                        }

                    } catch (\Throwable $e) {
                        \Log::error('Failed to cancel previous subscription: ' . $e->getMessage() . ' at line ' . $e->getLine());
                        // DB::rollBack();
                        // return $this->apiError('Failed to cancel previous subscription.');
                    }
                }

                $startDate = now();
                $endDate = now()->addDays(30); // adjust according to plan interval
                // Save subscription in DB
                $sub = UserSubscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'stripe_subscription_id' => $paymentIntentId,
                    'status' => 'active',
                    'start_date' => $startDate,
                    'end_date' => $endDate, // adjust according to plan interval
                    'payment_method' => 'twint', 
                    'plan_details' => $plan->toArray(),
                    'auto_renew' => false, // adjust according to plan interval
                ]);

                // Save invoice
                $subInvoice = SubscriptionInvoice::create([
                    'subscription_id' => $sub->id,
                    'payment_method_id' => null,
                    'stripe_invoice_id' => $paymentIntentId,
                    'amount' => $paymentResponseData['amount'] / 100,
                    'currency' => $paymentResponseData['currency'] ?? 'chf',
                    'status' => 'paid',
                    'paid_at' => now(),
                    'due_date' => $endDate,
                ]);

                Transaction::create([
                    'user_id'         => $user->id,
                    'subscription_id' => $sub->id,
                    'plan_id'         => $plan->id,
                    'amount'          => $plan->price,
                    'currency'        => $plan->currency ?? config('constant.currency', 'CHF'),
                    'payment_status'  => 'paid',
                    'payment_method'  => 'twint',
                    'payment_data'    => json_encode($paymentResponseData),
                    'user_data'       => $user->toArray(),
                    'plan_data'       => $plan->toArray(),
                ]);

                DB::commit();

                Mail::to($user->email)->send(
                    new SubscriptionSuccessfulMail(
                        $user,
                        $plan,
                        $request->billing_cycle,
                        $startDate,
                        $endDate,
                        $plan->price
                    )
                );

                $superAdmin = User::whereHas('roles', function ($query) {
                        $query->where('name', 'Super Admin');
                })->first();

                Mail::to($superAdmin['email'])->send(
                    new NewSubscriptionNotificationMail(
                        $superAdmin,
                        $user,
                        $plan,
                        $request->billing_cycle,
                        $startDate,
                        $endDate,
                        $plan->price
                    )
                );
               

                return $this->apiSuccess([
                    'subscription' => $sub,
                    // 'invoice' => $subInvoice
                ],
                trans('messages.subscription_payment_added'));
            } else {
                return $this->apiError(trans('messages.already_subscribed_plan'), 'already_subscribed_plan', [], 403);
            }
        } catch (\Throwable $th) {
            // dd($th);
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function cancel(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:user_subscriptions,id',
        ],[],[
            'subscription_id' => trans('cruds.api.subscription_id'),
        ]);

        DB::beginTransaction();

        try {
            $subscription = UserSubscription::findOrFail($request->subscription_id);

            if($subscription->payment_method == 'stripe'){
                $stripe = new StripeClient(env('STRIPE_SECRET_KEY'));

                $stripe->subscriptions->update($subscription->stripe_subscription_id, [
                    'cancel_at_period_end' => true
                ]);
            }

            $subscription->cancel_at = $subscription->end_date; // adjust per billing interval
            $subscription->save();

            DB::commit();

            // Send deactivation email to user
            // $user = $subscription->user;
            // $plan = $subscription->plan;

            //     if (! $subscription || ! $subscription->user || ! $subscription->plan) {
            //         Log::warning("Skipping deactivation email, missing user/plan for subscription {$invoice->subscription}");
            //         return;
            // }

            // try {
            //     Mail::to($user->email)->queue(new PlanDeactivatedMail($plan, $user));
            // } catch (\Exception $e) {
            //     Log::error("Deactivation mail failed for user ID {$user->id}: " . $e->getMessage());
            // }

            return $this->apiSuccess([], trans('messages.subscription_cancelled'));
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->apiError($e->getMessage() ?: trans('messages.error_message'));
        }
    }


    public function verifyApplePurchase(Request $request)
    {
        $request->validate([
            'receipt_data' => 'required|string'
        ]);

        DB::beginTransaction();

        try {

            $url = config('services.apple.url') . "verifyReceipt";
            $receiptData = $request->receipt_data;

            // Log::channel('in_app_purchase')->info('Verify Apple: receiptData Data:', ['receiptData' => $receiptData]);

            $response = Http::post($url, [
                'receipt-data' => $receiptData,
                'password' => config('services.apple.shared_secret'),
                'exclude-old-transactions' => true
            ]);

            $data = $response->json();

            // Sandbox redirect
            if (($data['status'] ?? null) == 21007) {
                Log::channel('in_app_purchase')->info('Verify Sandbox receipt detected. Retrying in sandbox.');

                $sandboxUrl = config('services.apple.sandbox_url') . "verifyReceipt";

                $response = Http::post($sandboxUrl, [
                    'receipt-data' => $receiptData,
                    'password' => config('services.apple.shared_secret'),
                    'exclude-old-transactions' => true
                ]);

                $data = $response->json();
            }

            Log::channel('in_app_purchase')->info('Verify Apple: response data:', ['data' => $data]);

            if (($data['status'] ?? null) !== 0) {
                return $this->apiError('Invalid receipt');
            }

            if (empty($data['latest_receipt_info'])) {
                return $this->apiError('No subscription data found');
            }

            $professional = $request->user();
            $language = $professional->language;

            if (!$professional->is_professional) {
                return $this->apiError(trans('messages.professional_can_buy_plan'));
            }

            $nowMs = now()->timestamp * 1000;
            $billingCycle = "monthly";

            $activeItem = collect($data['latest_receipt_info'])
                ->filter(fn($item) =>
                    isset($item['expires_date_ms']) &&
                    $item['expires_date_ms'] > $nowMs
                )
                ->sortByDesc('expires_date_ms')
                ->first();

            Log::channel('in_app_purchase')->info('Verify Apple: Active subscription item:', ['latest' => $activeItem]);

            if (!$activeItem) {
                return $this->apiError('No active subscription found');
            }

            # Prevent Duplicate Transaction

            $existingTransaction = Transaction::where(
                'payment_id',
                $activeItem['transaction_id']
            )->first();


            #
            $productId = $activeItem['product_id'];
            $plan = Plan::where('ios_product_id', $productId)->firstOrFail();
            $price = $plan->price;

            // Fetch next plan once and reuse
            $nextPlanData = $this->getNextPlan($data, $productId, $language);

            Log::channel('in_app_purchase')->info('Verify Apple: Next Plan Data:', ['next_plan' => $nextPlanData]);

            $activeSubscription = UserSubscription::where('user_id', $professional->id)
            ->where('status', 'active')
            ->latest()
            ->first();

            Log::channel('in_app_purchase')->info('Verify Apple: Active subscription before update:', ['active_subscription' => $activeSubscription]);
            
            if ($activeSubscription && $nextPlanData) {
                $activeSubscription->update(['scheduled_plan' => $nextPlanData['plan_id']]);
            }
            #

            if($activeSubscription && $activeSubscription->payment_method != 'app_store' ){
                try {

                        Log::channel('in_app_purchase')->info('Verify Apple: Cancelling non-Apple subscription before creating Apple subscription', [
                            'subscription_id' => $activeSubscription->id,
                            'payment_method' => $activeSubscription->payment_method
                        ]);

                        if (in_array($activeSubscription->payment_method, ['stripe'])) {

                            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET_KEY'));

                            $stripe->subscriptions->cancel(
                                $activeSubscription->stripe_subscription_id,
                                []
                            );

                            Log::channel('in_app_purchase')->info('Verify Apple: Stripe subscription cancelled successfully', [
                                'stripe_subscription_id' => $activeSubscription->stripe_subscription_id
                            ]);
                        }

                        // Update DB only after successful Stripe cancel
                        $activeSubscription->update([
                            'status' => 'expired',
                            'auto_renew' => 0,
                            'end_date' => now(),
                            'canceled_at' => now(),
                        ]);

                        Log::channel('in_app_purchase')->info('Verify Apple: Local subscription marked as cancelled', [
                            'subscription_id' => $activeSubscription->id
                        ]);

                    } catch (\Throwable $e) {

                        Log::channel('in_app_purchase')->error('Verify Apple: Failed cancelling previous subscription', [
                            'user_id' => $professional->id,
                            'subscription_id' => $activeSubscription->id ?? null,
                            'error' => $e->getMessage(),
                            'line' => $e->getLine()
                        ]);

                        // throw new \Exception('Failed to cancel previous subscription. Please try again.');
                    }
            }

            if ($existingTransaction) {

                $currentPlanName = $existingTransaction->subscription->plan->{"name_" . $language} ?? null;

                $responseData = [
                    'current_plan' => $currentPlanName,
                    // 'next_plan' => $this->getNextPlan($data, $activeItem['product_id'], $language)
                    'next_plan' => $nextPlanData
                ];

                $message = trans('messages.subscription_payment_added', [
                    'plan_name' => $currentPlanName ?? ''
                ]);

                Log::channel('in_app_purchase')->info('Verify Apple: Duplicate transaction prevented', [
                    'user_id' => $professional->id,
                    'transaction_id' => $activeItem['transaction_id'],
                    'response' => [
                        'success' => true,
                        'message' => $message,
                        'data' => $responseData
                    ]
                ]);

                DB::commit();

                return $this->apiSuccess($responseData, $message);
            }

            // $productId = $activeItem['product_id'];
            // $plan = Plan::where('ios_product_id', $productId)->firstOrFail();
            // $price = $plan->monthly_price;

            $startDate = Carbon::createFromTimestampMs(
                $activeItem['purchase_date_ms'],
                'UTC'
            )->setTimezone(config('app.timezone'));

            $endDate = Carbon::createFromTimestampMs(
                $activeItem['expires_date_ms'],
                'UTC'
            )->setTimezone(config('app.timezone'));

            // $activeSubscription = UserSubscription::where('user_id', $master->id)
            //     ->where('status', 'active')
            //     ->latest()
            //     ->first();

            if ($activeSubscription && $activeSubscription->plan_id !== $plan->id) {
                // $activeSubscription->update(['status' => 'active_cancelled']);
            }

            $userSubscription = UserSubscription::create([
                'user_id' => $professional->id,
                'plan_id' => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'billing_cycle' => $billingCycle,
                'original_transaction_id' => $activeItem['original_transaction_id'],
                'transaction_id' => $activeItem['transaction_id'],
                'payment_method' => 'app_store',
                'price' => $price,
                'plan_details' => $plan,
                'user_data' => json_encode($professional->getDetails()),
            ]);

            Transaction::create([
                'user_id' => $professional->id,
                'plan_id' => $plan->id,
                'subscription_id' => $userSubscription->id,
                'payment_id' => $activeItem['transaction_id'],
                'registration_id' => $activeItem['transaction_id'],
                'amount' => $price,
                'payment_status' => 'paid',
                'payment_method' => 'app_store',
                'payment_data' => $activeItem,
                'user_data' => $professional->getDetails(),
                'plan_data' => $plan,
            ]);

            if ($professional->is_ban == 1) {
                $professional->update(['is_ban' => 0]);
                // sendUserNotification(
                //     $professional->id,
                //     'master_unbanned_title',
                //     'master_sub_unbanned_message',
                //     'subscription_ban_status'
                // );
            }

            DB::commit();

            $responseData = [
                'current_plan' => $plan->{'name_' . $language},
                // 'next_plan' => $this->getNextPlan($data, $productId, $language)
                'next_plan' => $nextPlanData
            ];

            $message = trans('messages.subscription_payment_added', [
                'plan_name' => $plan->{'name_' . $language}
            ]);

            Log::channel('in_app_purchase')->info('Verify Apple: Subscription stored successfully', [
                'user_id' => $professional->id,
                'plan_id' => $plan->id,
                'transaction_id' => $activeItem['transaction_id'],
                'response' => [
                    'success' => true,
                    'message' => $message,
                    'data' => $responseData
                ]
            ]);

            //   Send Mail To Professional
            try{
                Mail::to($professional->email)->send(new SubscriptionSuccessfulMail($professional, $plan, $billingCycle, $startDate, $endDate, $price));

            } catch (\Exception $th) {
                Log::channel('in_app_purchase')->info('Apple Webhook Subscription Successful Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
            }

            $superAdmin = User::whereHas('roles', function ($query) {
                $query->where('name', 'Super Admin');
            })->first();

            // Send Mail to Superadmin
            try{
                Mail::to(getSetting('support_email'))->send(new NewSubscriptionNotificationMail($superAdmin, $professional, $plan, $billingCycle, $startDate, $endDate, $price));
            } catch (\Exception $th) {
                Log::channel('in_app_purchase')->info('Apple Webhook New Subscription Notification Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
            }

            return $this->apiSuccess($responseData, $message);

        } catch (\Throwable $th) {

            DB::rollBack();

            Log::channel('in_app_purchase')->info('Verify Apple Error:', [
                'error' => $th->getMessage(),
                'line' => $th->getLine()
            ]);

            return $this->apiError($th->getMessage());
        }
    }

    private function getNextPlan($data, $currentProductId, $language)
    {
        if (!empty($data['pending_renewal_info'][0]['auto_renew_product_id'])) {

            $nextProductId = $data['pending_renewal_info'][0]['auto_renew_product_id'];

            if ($nextProductId !== $currentProductId) {

                $nextPlan = Plan::where('ios_product_id', $nextProductId)->first();

                if ($nextPlan) {
                    return [
                        'plan_id' => $nextPlan->id,
                        'plan_name' => $nextPlan->{'name_' . $language},
                        'product_id' => $nextProductId
                    ];
                }
            }
        }

        return false;
    }
}
