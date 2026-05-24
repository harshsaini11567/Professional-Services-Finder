<?php

namespace App\Domains\Core\Advertisement\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Advertisement extends Model
{
    use SoftDeletes;

    protected $table = 'advertisements';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'uuid',
        'status',
        'web_link',
        'start_date',
        'end_date'
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(Advertisement $model) {
            $model->uuid = Str::uuid();
        });

        static::deleting(function ($model) {
            // For soft-delete: deletes translation rows (or marks deleted if using SoftDeletes trait)
            $model->translations()->delete();
        });

    }

    public function translations()
    {
        return $this->hasMany(AdvertisementTranslation::class);
    }

    public function translation()
    {
        $locale = app()->getLocale();
        return $this->hasOne(AdvertisementTranslation::class)->where('locale', $locale);
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function advertisementImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'advertisement_image');
    }

    public function getAdvertisementImageUrlAttribute()
    {
        if ($this->advertisementImage) {
            return $this->advertisementImage->file_url;
        }
        return "";
    }
}
