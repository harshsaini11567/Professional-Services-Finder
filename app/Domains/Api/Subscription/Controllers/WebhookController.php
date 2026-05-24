<?php

namespace App\Domains\Api\Subscription\Controllers;

use App\Domains\Core\User\Models\User;
use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\Subscription\Models\Transaction;
use App\Domains\Core\Subscription\Models\UserSubscription;

use App\Domains\Admin\Subscription\Mail\SubscriptionExpiredMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionCancelledMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionSuccessfulMail;
use App\Domains\Admin\Subscription\Mail\SubscriptionExpiredRenewMail;
use App\Domains\Admin\Subscription\Mail\NewSubscriptionNotificationMail;

use App\Http\Controllers\APIController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class WebhookController extends APIController
{
    public function handle(Request $request)
    {
        try{
            // Optional security check
            // Log::channel('in_app_purchase')->info('Apple Webhook Received: ', $request->all());

            $signedPayload = $request->input('signedPayload');

            // Decode outer JWT header
            $header = json_decode(base64_decode(explode('.', $signedPayload)[0]), true);

            // Extract Apple's certificate from header
            $x5c = $header['x5c'][0];

            $publicKey = "-----BEGIN CERTIFICATE-----\n"
                . chunk_split($x5c, 64, "\n")
                . "-----END CERTIFICATE-----\n";

            // Decode & verify outer JWT
            $decoded = JWT::decode($signedPayload, new Key($publicKey, 'ES256'));

            $payload = (array) $decoded;

            // Decode nested signedTransactionInfo
            $transactionInfoJWT = $payload['data']->signedTransactionInfo ?? null;
            $transactionInfo = null;

            if ($transactionInfoJWT) {
                $transactionInfoDecoded = JWT::decode($transactionInfoJWT, new Key($publicKey, 'ES256'));
                $transactionInfo = (array) $transactionInfoDecoded;
            }

            // Decode nested signedRenewalInfo
            $renewalInfoJWT = $payload['data']->signedRenewalInfo ?? null;
            $renewalInfo = null;

            if ($renewalInfoJWT) {
                $renewalInfoDecoded = JWT::decode($renewalInfoJWT, new Key($publicKey, 'ES256'));
                $renewalInfo = (array) $renewalInfoDecoded;
            }

            // Merge everything for logging / processing
            $fullPayload = [
                'outer' => $payload,
                'transactionInfo' => $transactionInfo,
                'renewalInfo' => $renewalInfo,
            ];

            Log::channel('in_app_purchase')->info('Apple Webhook Payload:', $fullPayload);

            $type = $fullPayload['outer']['notificationType'];
            $info = $fullPayload['transactionInfo'];

            if (!$info) {
                return response()->json(['status' => 'ignored']);
            }

            if (!in_array($type, ['DID_RENEW', 'INTERACTIVE_RENEWAL','EXPIRED','DID_FAIL_TO_RENEW', 'DID_CHANGE_RENEWAL_PREF', 'DID_CHANGE_RENEWAL_STATUS'])) {
                return response()->json(['status' => 'ignored']);
            }

            switch ($type) {
                case 'DID_RENEW':
                case 'INTERACTIVE_RENEWAL':
                    $this->updateSubscription($info);

                    break;

                /**
                 * ❌ FAIL (Billing issue)
                 * Keep active until expiry
                 */
                case 'DID_FAIL_TO_RENEW':
                    $subscription = UserSubscription::where('transaction_id', $info['transactionId'])->where('status', 'active');
                    $userId = $subscription->user_id;
                    $subscription->update(['status' => 'in_grace']);

                    // $master = User::with('masterDetail')->find($userId);

                    $professional = User::find($userId); 
                    $professional_details = $professional->getDetails();

                    try{
                        // send mail to client regarding subscription expired due to renew fail
                        Mail::to($professional->email)->send(new SubscriptionExpiredRenewMail($professional));

                    } catch (\Exception $th) {
                            Log::channel('in_app_purchase')->info('Apple Webhook DID_FAIL_TO_RENEW Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
                    }
                    break;

                /**
                 * ⏰ DID_CHANGE_RENEWAL_PREF
                */
                case 'DID_CHANGE_RENEWAL_PREF':
                    $subtype = $fullPayload['outer']['subtype'];
                    if($subtype == "UPGRADE"){
                        $subscription = UserSubscription::whereHas('plan', function($q) { $q->where('ios_product_id', 'com.silver.monthly'); })->where('original_transaction_id', $info['originalTransactionId'])->whereIn('status', ['active', 'active_cancelled', 'in_grace'])->first();

                        Log::channel('in_app_purchase')->info('DID_CHANGE_RENEWAL_PREF : subscription active', [ 'sub_act' => $subscription->plan->name ?? 'no', 'sub_id' => $subscription->id ?? 'no']);

                        // $userId = $subscription->user_id;
                        // $master = User::with('masterDetail')->find($userId);
                    
                        $subscription->update(['status' => 'expired']);

                        $userId = $subscription->user_id;
                        $professional = User::find($userId); 
                        $professional_details = $professional->getDetails();

                        // send mail to client regarding subscription expired due to subscription expire
                        try{
                            Mail::to($professional->email)->send(new SubscriptionExpiredMail($professional));
                        } catch (\Exception $th) {
                            Log::channel('in_app_purchase')->info('Apple Webhook DID_CHANGE_RENEWAL_PREF Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
                        }
                    }

                    break;

                case 'DID_CHANGE_RENEWAL_STATUS':
                    $subtype = $fullPayload['outer']['subtype'];
                    if($subtype == "AUTO_RENEW_DISABLED"){
                        $subscription = UserSubscription::where('original_transaction_id', $info['originalTransactionId'])->whereIn('status', ['active', 'active_cancelled', 'in_grace'])->first();
                        
                        $subscription->update(['status' => 'active_cancelled']);

                        Log::channel('in_app_purchase')->info('DID_CHANGE_RENEWAL_STATUS : subscription cancelled', [ 'sub_act' => $subscription->plan->name ?? 'no', 'sub_id' => $subscription->id ?? 'no']);

                        // $userId = $subscription->user_id;
                        // $master = User::with('masterDetail')->find($userId);
        
                        $userId = $subscription->user_id;
                        $professional = User::find($userId); 
                        $professional_details = $professional->getDetails();

                        // send mail to client regarding subscription expired due to subscription cancelled
                        try {
                            Mail::to($professional->email)->send(new SubscriptionCancelledMail($professional));  
                        } catch (\Exception $th) {
                            Log::channel('in_app_purchase')->info('Apple Webhook DID_CHANGE_RENEWAL_STATUS Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
                        }
                    }
                    break;


                case 'EXPIRED':
                    $subscription = UserSubscription::where('transaction_id', $info['transactionId'])
                        ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
                        ->first();
                    
                        Log::channel('in_app_purchase')->info('Verify Apple Webhook: Processing EXPIRED event', [
                            'transaction_id' => $info['transactionId'],
                            'original_transaction_id' => $info['originalTransactionId'],
                            'active_subscription_found' => $subscription ? 'yes' : 'no',
                        ]);

                    if ($subscription) {
                        $subscription->update(['status' => 'expired']);
                        $userId = $subscription->user_id;

                        // $master = User::with('masterDetail')->find($userId);
                        $professional = User::find($userId); 
                        $professional_details = $professional->getDetails();

                        try {
                            // Mail::to($master->email)->send(new SubscriptionExpiredMail($master));

                            Mail::to($professional->email)->send(new SubscriptionExpiredMail($professional));

                        } catch (\Exception $th) {
                            Log::channel('in_app_purchase')->info('Apple Webhook EXPIRED Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
                        }
                        
                        Log::channel('in_app_purchase')->info('Apple Webhook: Subscription expired updated', [
                            'user_id' => $userId,
                            'transaction_id' => $info['transactionId'],
                            'status' => 'expired'
                        ]);
                    } else {
                        Log::channel('in_app_purchase')->warning('Apple Webhook: No active subscription found to expire', [
                            'original_transaction_id' => $info['originalTransactionId']
                        ]);
                    }
                    break;

                
                case 'CANCEL':

                    $subscription = UserSubscription::where('transaction_id', $info['transaction_id'])
                    ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])->first();
                    $userId = $subscription->user_id;
                    if ($subscription) {
                        
                    }

                    break;
                default:
                    return response()->json(['status' => 'ignored']);
            }
            return response()->json(['status' => 'ok']);
        }catch (\Exception $e) {
            Log::channel('in_app_purchase')->error('Apple Webhook Error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }


    private function updateSubscription($info)
    {
        DB::beginTransaction();
        try {
            // Prevent duplicate renewal
            if (UserSubscription::where('transaction_id', $info['transactionId'])->exists()) {
                Log::channel('in_app_purchase')->warning('Apple Webhook: Duplicate transactionId received, ignoring', ['transactionId' => $info['transactionId']]);
                return response()->json(['status' => 'duplicate']);
            }

            $startDate = Carbon::createFromTimestampMs($info['purchaseDate'], 'UTC')->setTimezone('UTC')->setTimezone(config('app.timezone'));
            $endDate = Carbon::createFromTimestampMs($info['expiresDate'], 'UTC')->setTimezone('UTC')->setTimezone(config('app.timezone'));

            $plan = Plan::where('ios_product_id', $info['productId'])->first();

            if (!$plan) {
                Log::channel('in_app_purchase')->warning('Apple Webhook: No matching plan found for productId', ['productId' => $info['productId']]);
                return response()->json(['status' => 'plan does not exists']);
            }

            // Expire previous active subscription
            $subscription = UserSubscription::where('original_transaction_id', $info['originalTransactionId'])->where('status', 'active')->first(); //->where('plan_id', $plan->id)
            
            Log::channel('in_app_purchase')->info('Apple Webhook: Found previous active subscription', [
                'subscription_id' => $subscription->id ?? 'no',
                'user_id' => $subscription->user_id ?? 'no',
                'plan_id' => $subscription->plan_id ?? 'no',
            ]);
            
            $userId = $subscription->user_id;
            $subscription->update(['status' => 'expired']);

            // $master = User::with('masterDetail')->find($userId);
            // $master = User::with('masterDetail')->find($userId);
            $professional = User::find($userId); 
            
            $isProfessional = $professional->is_professional;
            if (!$isProfessional) {
                Log::channel('in_app_purchase')->warning('Apple Webhook: User is not a professional, cannot buy plan', ['user_id' => $userId]);
                return $this->apiError(trans('messages.professional_can_buy_plan'));
            }
            
            $professional_details = $professional->getDetails();

            $price = $plan->price;
            $billingCycle = "monthly";

            // Create Subscription
            $userSubscription = UserSubscription::create([
                'user_id' => $userId,
                'plan_id'  => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'payment_method' => 'app_store',
                'billing_cycle' => $billingCycle,
                'original_transaction_id' => $info['originalTransactionId'],
                'transaction_id' => $info['transactionId'],
                'payment_method' => 'app_store',
                'price' => $price,
                'plan_details' => $plan,
                'user_data' => json_encode($professional_details),
            ]);
            // create Transaction Record
            $userSubscriptionId = $userSubscription->id;
            
            Transaction::create([
                'user_id' => $userId,
                'plan_id' => $plan->id,
                'subscription_id' => $userSubscriptionId,
                'payment_id' => $info['transactionId'],
                'registration_id' => $info['transactionId'] ?? null,
                'amount' => $price,
                'payment_status' => 'paid',
                'payment_method' => 'app_store',
                'payment_data'   => $info,
                'user_data' => $professional_details,
                'plan_data' => $plan,
            ]);

            // Update if Professional Ban
            if ($professional->is_ban == 1) {
                $professional->update(['is_ban' => 0]);

                // sendUserNotification($professional->id, 'professional_unbanned_title', 'professional_sub_unbanned_message', 'subscription_ban_status');
            }
            DB::commit();
           
            try {
                // Send Mail To Master
                // Mail::to($master->email)->send(new SubscriptionSuccessfulMail($master, $plan, $billingCycle, $startDate, $endDate, $price));
                
                Mail::to($professional->email)->send(new SubscriptionSuccessfulMail($professional, $plan, $billingCycle, $startDate, $endDate, $price));

                // // Send Mail To Super Admin
                $superAdmin = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Super Admin');
                })->first();
                
                Mail::to(getSetting('support_email'))->send(new NewSubscriptionNotificationMail($superAdmin, $professional, $plan, $billingCycle, $startDate, $endDate, $price));
            
            } catch (\Exception $th) {
                Log::channel('in_app_purchase')->info('Apple Webhook Mail sent error: ' . $th->getMessage() . ' at '  . $th->getLine());
            }
            Log::channel('in_app_purchase')->info('Apple Webhook Completed');
        } catch (\Exception $th) {
            DB::rollback();
            Log::channel('in_app_purchase')->info('Apple Webhook updateSubscription error: ' . $th->getMessage() . ' at '  . $th->getLine());
        }

     
    }
}
