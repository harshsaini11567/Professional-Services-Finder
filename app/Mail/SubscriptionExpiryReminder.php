<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiryReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $subscription;
    public $daysLeft;
    public $language;

    public function __construct($subscription, $daysLeft)
    {
        $this->subscription = $subscription;
        $this->daysLeft = $daysLeft;
        $this->language = $subscription?->user?->language ?? 'de';
    }

    public function build()
    {
        return $this->subject(trans('emails.subscription_expire_reminder.subject', ['days_left' => $this->daysLeft], $this->language))
                    ->view('Layouts::emails.subscription.subscription_expire_reminder');
    }
}
