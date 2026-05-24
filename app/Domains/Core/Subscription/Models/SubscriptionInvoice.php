<?php

namespace App\Domains\Core\Subscription\Models;

use App\Domains\Core\Plan\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;

class SubscriptionInvoice extends Model
{
    protected $fillable = [
        'subscription_id',
        'payment_method_id',
        'stripe_invoice_id',
        'amount',
        'currency',
        'status',
        'due_date',
        'paid_at'
    ];

    public function subscription()
    {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }
}
