<?php

namespace App\Domains\Api\Subscription\Controllers;


use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Auth;
use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\Subscription\Models\UserSubscription;

class PlanController extends APIController
{
    public function list()
    {
        try {
            $user = Auth::user();
            $plans = Plan::with('translation')->where('is_active', 1)->get();

            $activeSubscription = UserSubscription::where('user_id', $user->id)
            ->where('end_date', '>=', now())
            ->whereStatus('active')
            ->with('plan.translation')
            ->first();

            $plansData = $plans->map(function ($plan) use ($activeSubscription) {
                return [
                    'id'                => $plan->id,
                    'plan_name'         => $plan->translation?->name ?? '',
                    'description'       => $plan->translation?->description ?? '',
                    'price'             => $plan->price,
                    'stripe_product_id' => $plan->stripe_product_id,
                    'stripe_price_id'   => $plan->stripe_price_id,
                    'start_date'        => $activeSubscription && $activeSubscription->plan_id === $plan->id ? $activeSubscription->start_date : null,
                    'end_date'          => $activeSubscription && $activeSubscription->plan_id === $plan->id ? $activeSubscription->end_date : null,
                    'currency'          => $plan->currency,
                    'is_active'         => $activeSubscription && $activeSubscription->plan_id === $plan->id,
                    'scheduled_plan'      => $activeSubscription && $activeSubscription->scheduled_plan_id === $plan->id ?? 0,
                ];
            });

            if (!$activeSubscription) {
                $freePlan = [
                    'id'            => 0,
                    'plan_name'     => trans('messages.basic_plan_name'),
                    'description'   => trans('messages.basic_plan_des'),
                    'price'         => 0,
                    'currency'      => config('constant.currency', 'CHF'),
                    'is_active'     => true,
                ];
                $plansData->prepend($freePlan);
            }
            return $this->apiSuccess([
                'plans' => $plansData->values(), 
                'active_plan_payment_method' => $activeSubscription && $activeSubscription->payment_method ? $activeSubscription->payment_method : ''
            ]);
        } catch (\Throwable $e) {
            return $this->apiError(trans('messages.error_message'), 500);
        }
    }
}
