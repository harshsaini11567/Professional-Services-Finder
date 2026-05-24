<?php

namespace App\Console\Commands;

use App\Domains\Core\Subscription\Models\UserSubscription;
use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Mail\SubscriptionExpiryReminder;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendSubscriptionExpiryReminders extends Command
{
    protected $signature = 'subscriptions:send-expiry-reminders';
    protected $description = 'Send subscription expiry reminder emails';

    public function handle()
    {
        $today = Carbon::today();

        $days = [7, 1];

        foreach ($days as $day) {
            $targetDate = $today->copy()->addDays($day);

            $subscriptions = UserSubscription::with('user')
                ->where(function ($q) {
                    $q->where('payment_method', 'twint')
                    ->orWhereNotNull('cancel_at');
                })
                ->whereDate('end_date', $targetDate)
                ->get();

            foreach ($subscriptions as $subscription) {
                Mail::to($subscription->user->email)->send(new SubscriptionExpiryReminder($subscription, $day));
            }
        }

        $this->info('Subscription expiry reminders sent successfully.');
    }
}
