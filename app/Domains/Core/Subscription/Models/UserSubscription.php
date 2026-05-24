<?php

namespace App\Domains\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Plan\Models\Plan;
use App\Domains\Core\Subscription\Models\Transaction;

class UserSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'stripe_subscription_id',
        'start_date',
        'end_date',
        'payment_method',
        'plan_details',
        'billing_cycle',
        'original_transaction_id',
        'transaction_id',
        'price',
        'plan_details',
        'user_data',
        'status',
        'cancel_at',
        'canceled_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'cancel_at' => 'datetime',
        'canceled_at' => 'datetime',
        'plan_details' => 'array',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscriptonInvoice()
    {
        return $this->hasMany(SubscriptionInvoice::class, 'subscription_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'subscription_id');
    }
}
