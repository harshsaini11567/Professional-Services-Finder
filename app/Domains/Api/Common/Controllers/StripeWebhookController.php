<?php

namespace App\Domains\Api\Common\Controllers;

use App\Domains\Core\Subscription\Models\SubscriptionInvoice;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class StripeWebhookController extends APIController
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->server('HTTP_STRIPE_SIGNATURE');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, env('STRIPE_WEBHOOK_SECRET'));
        } catch (\Exception $e) {
            Log::channel('stripe')->error('Stripe Webhook Error', [
                'message' => $e->getMessage(),
                'payload' => $payload,
            ]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'invoice.payment_succeeded':
                $this->handleRenewSuccess($event->data->object);
                break;

            case 'invoice.payment_failed':
                $this->handleRenewFailed($event->data->object);
                break;

            default:
                // Ignore all other events
                Log::channel('stripe')->info("Ignored event: {$event->type}");
        }

        return response()->json(['status' => 'success']);
    }

    private function handleRenewSuccess($invoice)
    {
        if (!empty($invoice->subscription)) {
            $subscriptionId = $invoice->subscription;
        } elseif (!empty($invoice->parent->subscription_details->subscription)) {
            $subscriptionId = $invoice->parent->subscription_details->subscription;
        } else {
            $subscriptionId = $invoice->lines->data[0]->parent->subscription_item_details->subscription ?? null;
        }
        
        // Billing reason tells us if it's a renewal
        $billingReason = $invoice->billing_reason;

        if ($billingReason !== 'subscription_cycle') {
            // Skip if it's not a renewal (first-time or plan-change payment)
            Log::channel('stripe')->info('Ignored non-renewal invoice', [
                'invoice_id' => $invoice->id,
                'subscription_id' => $subscriptionId,
                'billing_reason' => $billingReason,
            ]);
            return;
        }
        
        
        
        Log::channel('stripe')->info('Subscription Renewed Successfully', [
            'invoice_id' => $invoice->id,
            'subscription_id' => $subscriptionId,
            'amount' => $invoice->amount_paid / 100,
        ]);

        $expiredSubscription = UserSubscription::with(['user', 'plan'])->where('stripe_subscription_id', $subscriptionId)->first();
        if ($expiredSubscription) {
            if($expiredSubscription->user && $expiredSubscription->user){
                $user = $expiredSubscription->user;
                $plan = $expiredSubscription->plan;

                // Make old subscription(s) expired in DB
                UserSubscription::where('user_id', $user->id)->where('status', 'active')->update(['status' => 'expired', 'canceled_at' => now()]);

                // Save subscription in DB
                $subscription = UserSubscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'stripe_subscription_id' => $subscriptionId,
                    'status' => 'active',
                    'start_date' => now(),
                    'plan_details'      => $plan->toArray(),
                    'end_date' => now()->addMonth(), // adjust according to plan interval
                    'auto_renew' => true, // adjust according to plan interval
                    'payment_method' => 'stripe',
                ]);

                SubscriptionInvoice::create([
                    'subscription_id' => $subscription->id,
                    'stripe_invoice_id' => $invoice->id,
                    'amount' => $invoice->amount_paid / 100,
                    'currency' => $invoice->currency,
                    'status' => $invoice->status,
                    'paid_at' => now(),
                ]);

                Transaction::create([
                    'user_id' => $subscription->user_id,
                    'subscription_id' => $subscription->id,
                    'plan_id' => $subscription->plan_id,
                    'amount' => $invoice->amount_paid / 100,
                    'currency' => $invoice->currency,
                    'payment_status' => 'paid',
                    'payment_method' => 'stripe',
                    'payment_data' => json_encode($invoice),
                ]);

                // Send activation email to user
                // try {
                //     Mail::to($subscription->user?->email)->queue(new PlanActivatedMail($plan, $subscription->user));
                // } catch (\Exception $e) {
                //     Log::error("Activation mail failed for user ID {$subscription->user_id}: " . $e->getMessage());
                // }

            }
        }
    }

    private function handleRenewFailed($invoice)
    {
        if (!empty($invoice->subscription)) {
            $subscriptionId = $invoice->subscription;
        } elseif (!empty($invoice->parent->subscription_details->subscription)) {
            $subscriptionId = $invoice->parent->subscription_details->subscription;
        } else {
            $subscriptionId = $invoice->lines->data[0]->parent->subscription_item_details->subscription ?? null;
        }
        
        if ($invoice->billing_reason !== 'subscription_cycle') {
            Log::channel('stripe')->info('Ignored non-renewal failed invoice', [
                'invoice_id' => $invoice->id,
                'subscription_id' => $subscriptionId,
                'billing_reason' => $invoice->billing_reason,
            ]);
            return;
        }

        Log::channel('stripe')->warning('Subscription Renewal Failed', [
            'invoice_id' => $invoice->id,
            'subscription_id' => $subscriptionId,
        ]);

        $subscription = UserSubscription::where('stripe_subscription_id', $subscriptionId)->first();
        if ($subscription) {
            $subscription->update(['status' => 'past_due']);
        }

        // Send deactivation email to user
        // $user = $subscription->user;
        // $plan = $subscription->plan;

        //     if (! $subscription || ! $subscription->user || ! $subscription->plan) {
        //         Log::warning("Skipping deactivation email, missing user/plan for subscription {$subscriptionId}");
        //         return;
        // }

        // try {
        //     Mail::to($user->email)->queue(new PlanDeactivatedMail($plan, $user));
        // } catch (\Exception $e) {
        //     Log::error("Deactivation mail failed for user ID {$user->id}: " . $e->getMessage());
        // }


    }
}
