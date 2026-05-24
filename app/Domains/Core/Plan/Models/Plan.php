<?php

namespace App\Domains\Core\Plan\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\Plan\Models\PlanTranslation;
use App\Domains\Core\Subscription\Models\UserSubscription;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'price',
        'currency',
        'stripe_product_id',
        'stripe_price_id',
        'is_active'
    ];

    protected $casts = [
        'price' => 'float',
        'is_active'     => 'boolean',
    ];

    /**
     * Relationship: All translations
     */
    public function translations(): HasMany
    {
        return $this->hasMany(PlanTranslation::class);
    }

    /**
     * Relationship: Current locale translation
     */
    public function translation()
    {
        return $this->hasOne(PlanTranslation::class)->where('locale', app()->getLocale());
    }

    public function translate($locale = null)
    {
        $locale = $locale ?: app()->getLocale();

        return $this->translations->firstWhere('locale', $locale);
    }


    /**
     * Accessor: Get translated name
     */
    public function getNameAttribute(): string
    {
        return optional($this->translation)->name ?? '';
    }

    /**
     * Accessor: Get translated description
     */
    public function getDescriptionAttribute(): string
    {
        return optional($this->translation)->description ?? '';
    }

    /**
     * Relationship: Subscriptions (if exists)
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class);
    }
}
