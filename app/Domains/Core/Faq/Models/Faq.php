<?php

namespace App\Domains\Core\Faq\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faq extends Model
{

    protected $table = 'faqs';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'uuid'
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(Faq $model) {
            $model->uuid = Str::uuid();
        });

        static::deleting(function ($model) {
            // For soft-delete: deletes translation rows (or marks deleted if using SoftDeletes trait)
            $model->translations()->delete();
        });
    }

    public function translations()
    {
        return $this->hasMany(FaqTranslation::class);
    }

    public function translation()
    {
        $locale = app()->getLocale();
        return $this->hasOne(FaqTranslation::class)->where('locale', $locale);
    }
    
    public function getFaqAttribute()
    {
        $translation = $this->translation();
        if ($translation) {
            return [
                'question' => $translation->question,
                'answer' => $translation->answer,
            ];
        }

        return null;
    }
}
